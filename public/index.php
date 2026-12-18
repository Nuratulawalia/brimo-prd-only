<?php
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/db.php';

$halaman = $_GET['page'] ?? 'beranda';
$layanan = layanan_semua();
$qris = $layanan['QRIS'];

if ($halaman === 'status') {
    header('Content-Type: application/json');
    echo json_encode(array_values($layanan));
    exit;
}

if ($halaman === 'beranda') {
    kepala('Beranda / Menu Transaksi');
    echo '<div class="box">Saldo: ' . e(rupiah(SALDO)) . '</div>';
    echo '<p><a class="btn" href="index.php?page=bayar">QRIS (' . ($qris['status'] === 'terganggu' ? 'Terganggu' : 'Normal') . ')</a></p>';
    if ($qris['status'] === 'terganggu') {
        echo '<p>Perkiraan layanan QRIS pulih: ' . (int) $qris['perkiraan_pulih_menit'] . ' menit</p>';
    }
    echo '<p><a class="btn" href="index.php?page=cara-lain">Transfer (' . ($layanan['Transfer']['status'] === 'normal' ? 'Normal' : 'Terganggu') . ')</a></p>';
    echo '<p><a class="btn" href="index.php?page=cara-lain">Top Up (' . ($layanan['Top Up']['status'] === 'normal' ? 'Normal' : 'Terganggu') . ')</a></p>';
    echo '<p><a href="index.php?page=bantuan">Bantuan</a></p>';
    kaki();
} elseif ($halaman === 'bayar') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($qris['status'] === 'terganggu') {
            $id = transaksi_buat('QRIS', 'gagal', 'gangguan_layanan', 'belum_terpotong', null);
            pindah('index.php?page=gagal&tx=' . $id);
        }
        $id = transaksi_buat('QRIS', 'berhasil', null, 'terpotong', null);
        pindah('index.php?page=berhasil&tx=' . $id);
    }
    kepala('Pindai QRIS dan Konfirmasi');
    echo '<div class="box">Merchant: ' . e(MERCHANT) . '<br>Nominal: ' . e(rupiah(NOMINAL)) . '<br>Sumber dana: Rekening Tabungan</div>';
    echo '<form method="post"><button type="submit">Bayar</button></form>';
    echo '<p><a href="index.php?page=beranda">Batal</a></p>';
    kaki();
} elseif ($halaman === 'gagal') {
    $tx = transaksi_ambil((int) ($_GET['tx'] ?? 0));
    if (!$tx) { echo 'Transaksi tidak ditemukan'; exit; }
    kepala('Transaksi Gagal');
    echo '<div class="box">Penyebab: Gangguan sistem pada layanan QRIS.</div>';
    echo '<div class="box">Status dana: ' . ($tx['dana_status'] === 'belum_terpotong' ? 'Belum terpotong' : 'Sudah terpotong') . '</div>';
    echo '<div class="box">Perkiraan layanan pulih: ' . (int) $qris['perkiraan_pulih_menit'] . ' menit</div>';
    echo '<p><a class="btn alt" href="index.php?page=beranda">Coba lagi nanti</a></p>';
    echo '<p><a class="btn" href="index.php?page=cara-lain&tx=' . (int) $tx['id'] . '">Pakai cara lain</a></p>';
    echo '<p><a class="btn alt" href="index.php?page=bantuan&tx=' . (int) $tx['id'] . '">Hubungi bantuan</a></p>';
    kaki();
} elseif ($halaman === 'cara-lain') {
    $asal = isset($_GET['tx']) ? transaksi_ambil((int) $_GET['tx']) : null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pilih = $_POST['metode'] ?? '';
        if (in_array($pilih, ['Transfer', 'Top Up'], true)) {
            $id = transaksi_buat($pilih, 'berhasil', null, 'terpotong', $asal ? (int) $asal['id'] : null);
            pindah('index.php?page=berhasil&tx=' . $id);
        }
    }
    kepala('Cara Bayar Lain');
    echo '<form method="post">';
    echo '<label><input type="radio" name="metode" value="Transfer" checked> Transfer</label>';
    echo '<label><input type="radio" name="metode" value="Top Up"> Top Up / Saldo</label>';
    echo '<button type="submit">Lanjut</button></form>';
    echo '<p><a href="index.php?page=beranda">Kembali</a></p>';
    kaki();
} elseif ($halaman === 'berhasil') {
    $tx = transaksi_ambil((int) ($_GET['tx'] ?? 0));
    if (!$tx) { echo 'Transaksi tidak ditemukan'; exit; }
    kepala('Pembayaran Berhasil');
    echo '<div class="box">Penerima: ' . e($tx['merchant']) . '<br>Nominal: ' . e(rupiah((int) $tx['nominal'])) . '<br>Metode: ' . e($tx['metode']) . '<br>Status: Berhasil</div>';
    echo '<p><a class="btn" href="index.php?page=beranda">Kembali ke beranda</a></p>';
    kaki();
} elseif ($halaman === 'bantuan') {
    $asal = isset($_GET['tx']) ? transaksi_ambil((int) $_GET['tx']) : null;
    $pesan = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $s = db()->prepare('INSERT INTO laporan (transaksi_id, jenis, keterangan) VALUES (?,?,?)');
        $s->execute([$asal ? $asal['id'] : null, $_POST['jenis'] ?? 'Lainnya', $_POST['keterangan'] ?? '']);
        $pesan = 'Laporan berhasil dikirim.';
    }
    kepala('Bantuan / Laporkan Masalah');
    if ($pesan) { echo '<p>' . e($pesan) . '</p>'; }
    echo '<form method="post"><label>Jenis masalah</label><select name="jenis"><option>Transaksi QRIS gagal</option><option>Saldo terpotong tetapi gagal</option><option>Lainnya</option></select>';
    echo '<label>Keterangan</label><textarea name="keterangan"></textarea><button type="submit">Kirim</button></form>';
    echo '<p><a href="index.php?' . ($asal ? 'page=gagal&tx=' . (int) $asal['id'] : 'page=beranda') . '">Kembali</a></p>';
    kaki();
} else {
    echo 'Halaman tidak ditemukan';
}
