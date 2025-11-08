<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProvinsiSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama_provinsi' => 'Sumatera Utara'],
            ['nama_provinsi' => 'Jawa Barat'],
            ['nama_provinsi' => 'Jawa Tengah'],
        ];

        // Insert batch
        $this->db->table('provinsi')->insertBatch($data);
    }
}
