<?php
// Ainult Codespace'i jaoks: loob SQLite'i tabeli.
require 'db.php';

$db->exec(
    'CREATE TABLE IF NOT EXISTS haaled (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        valik TEXT NOT NULL,
        aeg TEXT DEFAULT CURRENT_TIMESTAMP
    )'
);

echo 'Tabel on valmis. <a href="index.php">Ava hääletus</a>';
