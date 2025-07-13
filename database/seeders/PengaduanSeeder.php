<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaduan;
use App\Models\User;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = User::where('role', 'mahasiswa')->get();

        $pengaduans = [
            [
                'judul' => 'AC Rusak di Ruang A2.2',
                'isi' => 'AC di ruang A2.2 tidak berfungsi dengan baik, udara yang keluar tidak dingin dan ada suara berisik.',
                'tujuan' => 'Perbaikan AC',
                'prodi' => 'Teknik Informatika',
                'status' => 'pending',
                'tanggapan' => null,
            ],
            [
                'judul' => 'Kursi Patah di Lab Komputer',
                'isi' => 'Ada beberapa kursi di lab komputer yang sudah patah dan tidak layak digunakan.',
                'tujuan' => 'Penggantian Kursi',
                'prodi' => 'Sistem Informasi',
                'status' => 'diproses',
                'tanggapan' => 'Sedang dalam proses pengadaan kursi baru.',
            ],
            [
                'judul' => 'Infocus Mati Total',
                'isi' => 'Infocus di ruang B1.1 mati total dan tidak bisa dinyalakan.',
                'tujuan' => 'Perbaikan Infocus',
                'prodi' => 'Teknik Informatika',
                'status' => 'selesai',
                'tanggapan' => 'Infocus sudah diperbaiki dan berfungsi normal.',
            ],
            [
                'judul' => 'Papan Tulis Hilang',
                'isi' => 'Papan tulis di ruang C3.1 hilang dan belum diganti.',
                'tujuan' => 'Penggantian Papan Tulis',
                'prodi' => 'Sistem Informasi',
                'status' => 'selesai',
                'tanggapan' => 'Papan tulis baru sudah dipasang.',
            ],
            [
                'judul' => 'WiFi Lambat di Area Kampus',
                'isi' => 'Koneksi WiFi di area kampus sangat lambat, terutama di jam-jam sibuk.',
                'tujuan' => 'Perbaikan Jaringan WiFi',
                'prodi' => 'Teknik Informatika',
                'status' => 'pending',
                'tanggapan' => null,
            ],
        ];

        foreach ($pengaduans as $index => $pengaduan) {
            Pengaduan::create([
                'user_id' => $mahasiswa[$index % count($mahasiswa)]->id,
                'judul' => $pengaduan['judul'],
                'isi' => $pengaduan['isi'],
                'tujuan' => $pengaduan['tujuan'],
                'prodi' => $pengaduan['prodi'],
                'bukti' => null,
                'status' => $pengaduan['status'],
                'tanggapan' => $pengaduan['tanggapan'],
            ]);
        }
    }
} 