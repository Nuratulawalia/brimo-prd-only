CREATE TABLE layanan_status (
  layanan TEXT PRIMARY KEY,
  status TEXT NOT NULL CHECK (status IN ('normal','terganggu')),
  perkiraan_pulih_menit INTEGER,
  diperbarui_pada TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE transaksi (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  merchant TEXT NOT NULL,
  nominal INTEGER NOT NULL,
  metode TEXT NOT NULL,
  status TEXT NOT NULL CHECK (status IN ('berhasil','gagal')),
  penyebab TEXT,
  dana_status TEXT NOT NULL DEFAULT 'belum_terpotong' CHECK (dana_status IN ('belum_terpotong','terpotong')),
  transaksi_asal INTEGER REFERENCES transaksi(id),
  dibuat_pada TEXT DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE laporan (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  transaksi_id INTEGER REFERENCES transaksi(id),
  jenis TEXT NOT NULL,
  keterangan TEXT,
  dibuat_pada TEXT DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO layanan_status (layanan, status, perkiraan_pulih_menit) VALUES
  ('QRIS','terganggu',30),
  ('Transfer','normal',NULL),
  ('Top Up','normal',NULL);
