<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['tipe_tiket' => 'Early Bird', 'harga' => 100000, 'kuota' => 50,  'benefit' => 'Sertifikat, snack'],
            ['tipe_tiket' => 'Regular',    'harga' => 150000, 'kuota' => 100, 'benefit' => 'Sertifikat, snack, materi'],
            ['tipe_tiket' => 'VIP',        'harga' => 300000, 'kuota' => 20,  'benefit' => 'Sertifikat, makan siang, merchandise, sesi tanya jawab'],
        ];

        foreach ($data as $row) {
            Ticket::updateOrCreate(['tipe_tiket' => $row['tipe_tiket']], $row);
        }
    }
}
