<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Program::query()->insert([
            [
                'nama' => 'Pengadaan Ambulans KSR-PMI Unit UMM',
                'kategori' => 'Fasilitas & Inventaris',
                'penanggung_jawab' => 'Divisi Inventaris',
                'tanggal_mulai' => '2026-01-10',
                'target_selesai' => '2026-06-30',
                'status' => 'Berlangsung',
                'progress' => 65,
                'deskripsi' => 'Pengadaan dan penyiapan unit ambulans operasional.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Pelatihan Pertolongan Pertama Nasional',
                'kategori' => 'Diklat & Pelatihan',
                'penanggung_jawab' => 'Divisi Pendidikan',
                'tanggal_mulai' => '2026-02-01',
                'target_selesai' => '2026-04-15',
                'status' => 'Akan Datang',
                'progress' => 25,
                'deskripsi' => 'Penyelenggaraan pelatihan sertifikasi pertolongan pertama.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
