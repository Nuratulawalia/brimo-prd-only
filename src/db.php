<?php
function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $dir = __DIR__ . '/../database';
    $file = $dir . '/brimo.sqlite';
    $baru = !file_exists($file);
    $pdo = new PDO('sqlite:' . $file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    if ($baru) {
        $pdo->exec(file_get_contents($dir . '/schema.sql'));
    }
    return $pdo;
}

function layanan_semua(): array
{
    $hasil = [];
    foreach (db()->query('SELECT * FROM layanan_status') as $r) {
        $hasil[$r['layanan']] = $r;
    }
    return $hasil;
}

function transaksi_ambil(int $id): ?array
{
    $s = db()->prepare('SELECT * FROM transaksi WHERE id = ?');
    $s->execute([$id]);
    return $s->fetch() ?: null;
}

function transaksi_buat(string $metode, string $status, ?string $penyebab, string $dana, ?int $asal): int
{
    $s = db()->prepare('INSERT INTO transaksi (merchant, nominal, metode, status, penyebab, dana_status, transaksi_asal) VALUES (?,?,?,?,?,?,?)');
    $s->execute([MERCHANT, NOMINAL, $metode, $status, $penyebab, $dana, $asal]);
    return (int) db()->lastInsertId();
}
