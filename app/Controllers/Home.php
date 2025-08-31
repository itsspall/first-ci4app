<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }
    public function testDB()
    {
        $db = \Config\Database::connect();
        $query = $db->query("SHOW TABLES");
        $results = $query->getResult();

        if ($results) {
            echo "✅ Database terkoneksi, jumlah tabel: " . count($results);
        } else {
            echo "❌ Tidak ada tabel atau gagal koneksi.";
        }
    }
}
