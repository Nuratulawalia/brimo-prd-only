<?php
const MERCHANT = 'Toko Berkah Kosan';
const NOMINAL = 25000;
const SALDO = 250000;

function e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }
function pindah($url) { header('Location: ' . $url); exit; }
function kepala($judul, $kembali = null) {
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($judul) . '</title><link rel="stylesheet" href="assets/style.css"></head><body><div class="wrap">';
    echo '<h2>' . e($judul) . '</h2>';
}
function kaki() { echo '</div></body></html>'; }
