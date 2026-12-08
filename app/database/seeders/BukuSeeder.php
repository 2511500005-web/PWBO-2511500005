<?php

require_once __DIR__ . '/../../models/Buku_model.php';
require_once __DIR__ . '/../../models/Penerbit_model.php';
require_once __DIR__ . '/../../models/Pengarang_model.php';

class BukuSeeder extends Seeder {
    private $topik = [
        'Sains' => ['Fisika Dasar', 'Kimia Organik', 'Biologi Sel', 'Astronomi', 'Geologi', 'Ekologi Hutan', 'Genetika', 'Mekanika Kuantum'],
        'Pengetahuan Umum' => ['Tata Surya', 'Negara-Negara Dunia', 'Sejarah Bumi', 'Budaya Nusantara', 'Alat Musik Tradisional', 'Flora dan Fauna', 'Cara Kerja Mesin', 'Hukum Alam'],
        'Komik' => ['Petualang Cilik', 'Pendekar Langit', 'Kota Robot', 'Detektif Kucing', 'Sekolah Ajaib', 'Pahlawan Hutan', 'Ninja Kecil', 'Penjelajah Waktu'],
        'Hiburan' => ['Cerita Lucu', 'Teka-Teki Seru', 'Humor Keluarga', 'Kumpulan Puisi Ceria', 'Lagu Anak Favorit', 'Dongeng Malam', 'Permainan Kata', 'Cerita Hewan'],
        'Pembelajaran' => ['Matematika SD', 'Bahasa Inggris Dasar', 'Membaca Cepat', 'Menulis Kreatif', 'Berhitung Mudah', 'Latihan Soal', 'Kosakata Anak', 'Pelajaran IPA'],
        'Agama' => ['Kisah Para Nabi', 'Akhlak Sehari-hari', 'Doa Pilihan', 'Kajian Keluarga', 'Panduan Ibadah', 'Renungan Harian', 'Cerita Hikmah', 'Nilai Kebaikan'],
        'Sejarah' => ['Kerajaan Nusantara', 'Perang Kemerdekaan', 'Tokoh Bangsa', 'Peradaban Kuno', 'Revolusi Industri', 'Perang Dunia', 'Sejarah Kota', 'Masa Kolonial'],
        'Teknologi' => ['Pemrograman Dasar', 'Jaringan Komputer', 'Kecerdasan Buatan', 'Basis Data', 'Robotika', 'Internet of Things', 'Keamanan Siber', 'Desain Web'],
        'Novel' => ['Kisah Cinta Remaja', 'Misteri di Kota Tua', 'Perjalanan Sang Pemuda', 'Rahasia Keluarga', 'Persahabatan Abadi', 'Pulau Tersembunyi', 'Surat dari Masa Lalu', 'Pelangi Setelah Hujan'],
        'Biografi' => ['Ilmuwan Dunia', 'Pengusaha Sukses', 'Tokoh Pendidikan', 'Pemimpin Inspiratif', 'Seniman Legendaris', 'Atlet Berprestasi', 'Penemu Hebat', 'Penulis Terkenal'],
    ];
    private $awalan = ['Pengantar', 'Panduan Lengkap', 'Dasar-Dasar', 'Ensiklopedia', 'Kisah', 'Belajar', 'Seri', 'Mengenal', 'Rahasia', 'Petualangan'];
    private $prefixPenerbit = ['Cakrawala', 'Mentari', 'Pelita', 'Samudra', 'Nusantara', 'Garuda', 'Lentera', 'Bintang', 'Surya', 'Harmoni', 'Pustaka', 'Bumi', 'Cendekia', 'Sinar', 'Rimba', 'Angkasa', 'Melati', 'Permata', 'Fajar', 'Teratai'];
    private $suffixPenerbit = ['Media', 'Press'];
    private $namaDepan = ['Ahmad', 'Siti', 'Budi', 'Dewi', 'Rizky', 'Nur', 'Agus', 'Ratna', 'Eko', 'Maya', 'Hendra', 'Lia', 'Yusuf', 'Fitri', 'Rudi', 'Sri', 'Dimas', 'Ayu', 'Bayu', 'Putri'];
    private $namaBelakang = ['Pratama', 'Hidayat', 'Wulandari', 'Saputra', 'Lestari', 'Kusuma', 'Setiawan', 'Permana', 'Anggraini', 'Nugroho', 'Maulana', 'Rahayu', 'Susanto', 'Firmansyah', 'Utami'];
    private $kota = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Semarang', 'Medan', 'Makassar', 'Denpasar', 'Palembang', 'Pekanbaru', 'Batam', 'Pangkalpinang', 'Malang', 'Surakarta', 'Bogor', 'Tangerang', 'Bekasi', 'Padang', 'Banjarmasin', 'Manado'];
    private $jalan = ['Merdeka', 'Sudirman', 'Ahmad Yani', 'Diponegoro', 'Gatot Subroto', 'Imam Bonjol', 'Pahlawan', 'Cendana', 'Melati', 'Anggrek'];

    public function run() {
        if (Buku_model::count() > 0) {
            echo "Data buku sudah ada, seeder buku dilewati.\n";
            return;
        }

        $waktu = date('Y-m-d H:i:s');

        $penerbit = [];
        for ($i = 0; $i < 40; $i++) {
            $penerbit[] = [
                'id' => $i + 1,
                'nama' => 'Penerbit ' . $this->prefixPenerbit[$i % 20] . ' ' . $this->suffixPenerbit[intdiv($i, 20)],
                'alamat' => $this->alamat($i),
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ];
        }

        $pengarang = [];
        $i = 0;
        foreach ($this->namaDepan as $depan) {
            foreach ($this->namaBelakang as $belakang) {
                $pengarang[] = [
                    'id' => $i + 1,
                    'nama' => $depan . ' ' . $belakang,
                    'alamat' => $this->alamat($i),
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ];
                $i++;
            }
        }

        $kategoriList = array_keys($this->topik);
        $jumlahKategori = count($kategoriList);
        $dipakai = [];
        $buku = [];
        for ($i = 0; $i < 2000; $i++) {
            $kategori = $kategoriList[$i % $jumlahKategori];
            $daftarTopik = $this->topik[$kategori];
            $n = intdiv($i, $jumlahKategori);
            $topik = $daftarTopik[$n % count($daftarTopik)];
            $judul = $this->awalan[intdiv($n, count($daftarTopik)) % count($this->awalan)] . ' ' . $topik;

            $hitung = isset($dipakai[$judul]) ? $dipakai[$judul] + 1 : 1;
            $dipakai[$judul] = $hitung;
            if ($hitung > 1) {
                $judul .= ' Jilid ' . $hitung;
            }

            $buku[] = [
                'id' => $i + 1,
                'penerbit_id' => ($i % 40) + 1,
                'pengarang_id' => (($i * 7) % 300) + 1,
                'judul' => $judul,
                'kategori' => $kategori,
                'tahun_terbit' => 1990 + (($i * 7) % 37),
                'isbn' => '978602' . str_pad((string) ($i + 1), 7, '0', STR_PAD_LEFT),
                'stok' => ($i * 13) % 30,
                'deskripsi' => 'Buku kategori ' . strtolower($kategori) . ' dengan topik ' . $topik . '.',
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ];
        }

        $data = Schema::ambil();
        $data['penerbit'] = $penerbit;
        $data['pengarang'] = $pengarang;
        $data['buku'] = $buku;
        Schema::simpan($data);

        echo 'Berhasil: ' . count($penerbit) . ' penerbit, ' . count($pengarang) . ' pengarang, ' . count($buku) . " buku.\n";
    }

    private function alamat($i) {
        return 'Jl. ' . $this->jalan[$i % count($this->jalan)] . ' No. ' . (($i * 7) % 150 + 1) . ', ' . $this->kota[$i % count($this->kota)];
    }
}