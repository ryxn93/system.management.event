<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('events')->insert([
    [
        'nama_event' => 'Seminar Laravel',
        'kategori' => 'Workshop',
        'tanggal_mulai' => '2025-02-10',
        'tanggal_selesai' => '2025-02-10',
        'lokasi' => 'Jakarta',
        'kuota' => 200,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nama_event' => 'Workshop Vue',
        'kategori' => 'Workshop',
        'tanggal_mulai' => '2025-03-01',
        'tanggal_selesai' => '2025-03-02',
        'lokasi' => 'Bandung',
        'kuota' => 50,
        'status' => 'draft',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nama_event' => 'Konferensi IT',
        'kategori' => 'Conference',
        'tanggal_mulai' => '2024-12-01',
        'tanggal_selesai' => '2024-12-01',
        'lokasi' => 'Surabaya',
        'kuota' => 300,
        'status' => 'completed',
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);

    }
}
