<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'judul_event'  => 'Workshop Laravel untuk Pemula',
                'deskripsi'    => 'Belajar dasar Laravel dari nol.',
                'kategori'     => 'Teknologi',
                'silabus'      => "Instalasi\nRouting\nMVC\nCRUD",
                'durasi_menit' => 180,
            ],
            [
                'judul_event'  => 'Seminar Digital Marketing',
                'deskripsi'    => 'Strategi pemasaran digital untuk UMKM.',
                'kategori'     => 'Bisnis',
                'silabus'      => "SEO\nSocial Media\nIklan Berbayar",
                'durasi_menit' => 120,
            ],
            [
                'judul_event'  => 'Pelatihan UI/UX Design',
                'deskripsi'    => 'Dasar perancangan antarmuka dan pengalaman pengguna.',
                'kategori'     => 'Teknologi',
                'silabus'      => "Riset Pengguna\nWireframe\nPrototype\nUsability Testing",
                'durasi_menit' => 150,
            ],
        ];

        foreach ($data as $row) {
            Event::updateOrCreate(['judul_event' => $row['judul_event']], $row);
        }
    }
}