<?php

namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $make = fn ($name, $email, $role) => User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
        ]);

        $make('Admin Garuda', 'admin@example.com', 'admin');

        $budi = $make('Budi Santoso', 'budi@example.com', 'klien');
        $siti = $make('Siti Rahayu', 'siti@example.com', 'klien');
        $agus = $make('Agus Wijaya', 'agus@example.com', 'klien');

        $dewi = $make('Dewi Lestari', 'dewi@example.com', 'developer');
        $eko = $make('Eko Prasetyo', 'eko@example.com', 'developer');
        $fitri = $make('Fitri Handayani', 'fitri@example.com', 'developer');
        $gilang = $make('Gilang Ramadhan', 'gilang@example.com', 'developer');

        $projects = [
            1 => [$budi, 'Website Toko Batik Online', 'Membutuhkan toko online dengan katalog produk, keranjang, dan halaman kontak. Desain responsif.', 'Web', 5000000, 10000000, '2027-12-31', 'terbuka'],
            2 => [$budi, 'Aplikasi Kasir Android', 'Aplikasi kasir sederhana untuk warung: catat transaksi, laporan harian, cetak struk via Bluetooth.', 'Mobile', 8000000, 15000000, '2027-11-30', 'terbuka'],
            3 => [$siti, 'Redesain Logo dan UI Kit', 'Redesain identitas visual startup kuliner beserta UI kit untuk aplikasi pemesanan.', 'Desain', 2000000, 4000000, '2026-09-01', 'ditutup'],
            4 => [$siti, 'Dashboard Analitik Penjualan', 'Dashboard grafik penjualan bulanan dari file CSV, dengan filter per cabang dan ekspor laporan.', 'Data', 6000000, 12000000, '2027-10-15', 'terbuka'],
            5 => [$agus, 'Chatbot Layanan Pelanggan', 'Chatbot FAQ untuk situs sekolah, dapat dijawab dalam bahasa Indonesia.', 'AI', 4000000, 8000000, '2026-08-20', 'terbuka'],
            6 => [$agus, 'Sistem Absensi Sekolah', 'Sistem absensi siswa berbasis web dengan rekap per kelas dan laporan bulanan untuk wali kelas.', 'Web', 7000000, 14000000, '2026-07-10', 'ditutup'],
            7 => [$budi, 'Migrasi Database ke MySQL', 'Memindahkan data inventaris dari spreadsheet ke MySQL dan membuat skrip impor.', 'Data', 3000000, 6000000, '2026-06-30', 'ditutup'],
            8 => [$siti, 'Landing Page Event Kampus', 'Satu halaman informasi acara seminar teknologi dengan formulir pendaftaran sederhana.', 'Web', 1500000, 3000000, '2027-09-01', 'terbuka'],
        ];

        $p = [];
        foreach ($projects as $i => [$client, $judul, $deskripsi, $kategori, $min, $max, $batas, $status]) {
            $p[$i] = Project::create([
                'client_id' => $client->id,
                'judul' => $judul,
                'deskripsi' => $deskripsi,
                'kategori' => $kategori,
                'budget_min' => $min,
                'budget_max' => $max,
                'batas_lelang' => $batas,
                'status' => $status,
            ]);
        }

        $bids = [
            [1, $dewi, 8500000, 30, 'Saya akan membangun dengan PHP dan MySQL, lengkap dengan panel admin produk.', false],
            [1, $eko, 7000000, 40, 'Pengalaman 3 tahun membuat toko online. Termasuk pelatihan penggunaan.', false],
            [1, $fitri, 9500000, 25, 'Desain premium bernuansa batik, dukungan perawatan 3 bulan.', false],
            [2, $dewi, 12000000, 45, 'Aplikasi native Kotlin, dukungan printer Bluetooth termasuk.', false],
            [2, $gilang, 10000000, 50, 'Memakai Flutter agar bisa juga dipakai di iOS nanti.', false],
            [3, $eko, 3000000, 14, 'Tiga konsep logo dan UI kit lengkap di Figma.', true],
            [3, $fitri, 3500000, 10, 'Revisi tak terbatas selama 2 minggu.', false],
            [4, $gilang, 9000000, 35, 'Dashboard dengan Chart dan ekspor PDF.', false],
            [4, $dewi, 11000000, 30, 'Termasuk modul impor CSV otomatis.', false],
            [4, $eko, 7500000, 45, 'Fokus pada grafik interaktif dan filter cabang.', false],
            [5, $fitri, 6000000, 30, 'Chatbot berbasis aturan dengan basis pengetahuan FAQ sekolah.', false],
            [6, $gilang, 11000000, 40, 'Sistem lengkap dengan rekap otomatis dan ekspor Excel.', true],
            [6, $dewi, 13000000, 35, 'Termasuk aplikasi pemindai kode QR untuk absensi.', false],
            [7, $eko, 4500000, 15, 'Skrip impor dengan validasi data dan laporan galat.', true],
            [7, $fitri, 5000000, 12, 'Termasuk dokumentasi skema dan pelatihan singkat.', false],
        ];

        foreach ($bids as [$projectNo, $dev, $harga, $durasi, $proposal, $winner]) {
            Bid::create([
                'project_id' => $p[$projectNo]->id,
                'developer_id' => $dev->id,
                'harga' => $harga,
                'durasi' => $durasi,
                'proposal' => $proposal,
                'is_winner' => $winner,
            ]);
        }
    }
}
