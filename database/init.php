<?php
// Membuat database baru dari schema.sql. Hapus database/brimo.sqlite untuk mengatur ulang data.
require __DIR__ . '/../src/db.php';
db();
echo "Database siap: database/brimo.sqlite\n";
