<?php
// XAMPP: MySQL andmebaas "haaletus", kasutaja root, parool tühi
// $db = new PDO('mysql:host=localhost;dbname=haaletus;charset=utf8mb4', 'root', '');

// Codespace'i jaoks kasutame SQLite'i. MySQL kasutamiseks vaheta kommentaarid
// ulevalt kahese andmebaasivaliku vahel.
$db = new PDO('sqlite:' . __DIR__ . '/haaletus.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
