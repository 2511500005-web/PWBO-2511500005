<?php

require_once __DIR__ . '/../../models/Jurusan_model.php';
require_once __DIR__ . '/../../models/MahasiswaAkademik_model.php';

class MahasiswaAkademikSeeder extends Seeder {
    private $namaDepan = ['Ahmad', 'Siti', 'Budi', 'Dewi', 'Rizky', 'Nur', 'Agus', 'Ratna', 'Eko', 'Maya', 'Hendra', 'Lia', 'Yusuf', 'Fitri', 'Rudi', 'Sri', 'Dimas', 'Ayu', 'Bayu', 'Putri', 'Fauzan', 'Nadia', 'Hafiz', 'Salsa', 'Ilham', 'Dinda', 'Reza', 'Laila', 'Galih', 'Tiara', 'Farhan', 'Mega', 'Arif', 'Rani', 'Taufik', 'Sinta', 'Wahyu', 'Intan', 'Gilang', 'Kartika'];
    private $namaBelakang = ['Pratama', 'Hidayat', 'Wulandari', 'Saputra', 'Lestari', 'Kusuma', 'Setiawan', 'Permana', 'Anggraini', 'Nugroho', 'Maulana', 'Rahayu', 'Susanto', 'Firmansyah', 'Utami', 'Ramadhan', 'Hakim', 'Oktavia', 'Syahputra', 'Nasution', 'Simanjuntak', 'Harahap', 'Tanjung', 'Siregar', 'Pangestu'];
    private $kota = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Semarang', 'Medan', 'Makassar', 'Denpasar', 'Palembang', 'Pekanbaru', 'Batam', 'Pangkalpinang', 'Malang', 'Surakarta', 'Bogor', 'Tangerang', 'Bekasi', 'Padang', 'Banjarmasin', 'Manado'];
    private $jalan = ['Merdeka', 'Sudirman', 'Ahmad Yani', 'Diponegoro', 'Gatot Subroto', 'Imam Bonjol', 'Pahlawan', 'Cendana', 'Melati', 'Anggrek'];

    public function run() {
        if (MahasiswaAkademik_model::count() > 0) {
            echo "Data mahasiswa akademik sudah ada, seeder dilewati.\n";
            return;
        }

        $data = Schema::ambil();
        $jurusanIds = [];
        foreach (isset($data['jurusan']) ? $data['jurusan'] : [] as $j) {
            $jurusanIds[] = $j['id'];
        }
        if (count($jurusanIds) === 0) {
            echo "Jurusan belum ada. Jalankan seeder jurusan terlebih dahulu.\n";
            return;
        }

        $waktu = date('Y-m-d H:i:s');
        $baris = [];
        for ($i = 0; $i < 1000; $i++) {
            $baris[] = [
                'id' => $i + 1,
                'jurusan_id' => $jurusanIds[$i % count($jurusanIds)],
                'nim' => '2024' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'nama' => $this->namaDepan[$i % 40] . ' ' . $this->namaBelakang[intdiv($i, 40) % 25],
                'angkatan' => 2022 + ($i % 4),
                'semester' => 1 + (($i * 3) % 8),
                'alamat' => 'Jl. ' . $this->jalan[$i % count($this->jalan)] . ' No. ' . (($i * 7) % 150 + 1) . ', ' . $this->kota[$i % count($this->kota)],
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ];
        }

        $data['mahasiswa_akademik'] = $baris;
        Schema::simpan($data);

        echo 'Berhasil: ' . count($baris) . " mahasiswa akademik.\n";
    }
}