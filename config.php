<?php
// Konfigurasi aplikasi. File ini mengembalikan array dan dibaca oleh
// index.php (base_url) dan class Database (db).
return [
    // Nama folder project di htdocs/www. Sesuaikan jika folder diganti nama.
    // Contoh: project di htdocs/lab10_php_oop -> "/lab10_php_oop"
    // Jika memakai virtual host / root domain, isi dengan "" (string kosong).
    "base_url" => "/lab10_php_oop",

    "db" => [
        "host"     => "localhost",
        "username" => "root",
        "password" => "",
        "db_name"  => "latihan_oop",
    ],
];
