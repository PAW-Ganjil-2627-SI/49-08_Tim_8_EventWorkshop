<?php

namespace Database\Seeders;

use App\Models\Peserta;
use Illuminate\Database\Seeder;

class PesertaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'Jihan Nabila', 'kampus' => 'Telkom University', 'prodi' => 'S1 Sistem Informasi', 'kontak' => '08123456789', 'email' => 'jihan@example.com'],
            ['nama' => 'Amalia',       'kampus' => 'Telkom University', 'prodi' => 'S1 Sistem Informasi', 'kontak' => '08214365879', 'email' => 'amalia@example.com'],
            ['nama' => 'Dian Puspa',   'kampus' => 'Telkom University', 'prodi' => 'S1 Sistem Informasi', 'kontak' => '08192837465', 'email' => 'dian@example.com'],
        ];

        foreach ($data as $row) {
            Peserta::updateOrCreate(['email' => $row['email']], $row);
        }
    }
}
