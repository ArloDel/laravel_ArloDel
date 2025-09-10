<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RumahSakit;

class RumahSakitSeeder extends Seeder {
    public function run(): void {
        RumahSakit::create([
            'nama' => 'RS Harapan Sehat',
            'alamat' => 'Jl. Sehat No. 1',
            'email' => 'info@harapan.com',
            'telepon' => '021123456'
        ]);

        RumahSakit::create([
            'nama' => 'RS Kasih Ibu',
            'alamat' => 'Jl. Kasih No. 99',
            'email' => 'info@kasihibu.com',
            'telepon' => '021987654'
        ]);
    }
}
