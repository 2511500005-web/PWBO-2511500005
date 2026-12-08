<?php

class Seed extends Controller {
    private $tabelData = ['jurusan', 'mahasiswa_akademik', 'penerbit', 'pengarang', 'buku'];

    public function index() {
        $data['judul'] = 'Isi Data Bawaan';
        $this->view('templates/header', $data);

        if (!isset($_GET['yakin'])) {
            echo '<h3>Isi Data Bawaan</h3>';
            echo '<p>Proses ini menghapus data Jurusan, Mahasiswa Akademik, Penerbit, Pengarang, dan Buku, lalu mengisi ulang dengan data bawaan.</p>';
            echo '<p><a href="' . BASEURL . '/seed?yakin=1" class="btn btn-danger">Ya, isi ulang data bawaan</a> <a href="' . BASEURL . '/akademik" class="btn btn-secondary">Batal</a></p>';
        } else {
            $this->jalankan();
        }

        $this->view('templates/footer', $data);
    }

    private function jalankan() {
        ob_start();
        try {
            Migrator::migrate();
            $this->kosongkan();
            require_once __DIR__ . '/../database/seeders/JurusanSeeder.php';
            require_once __DIR__ . '/../database/seeders/MahasiswaAkademikSeeder.php';
            require_once __DIR__ . '/../database/seeders/BukuSeeder.php';
            (new JurusanSeeder())->run();
            (new MahasiswaAkademikSeeder())->run();
            (new BukuSeeder())->run();
        } catch (Throwable $e) {
            echo 'Error: ' . $e->getMessage() . "\n";
        }
        $keluaran = ob_get_clean();

        $data = Schema::ambil();
        echo '<h3>Hasil</h3>';
        echo '<pre>' . e($keluaran) . '</pre>';
        echo '<ul>';
        echo '<li>Jurusan: ' . count(isset($data['jurusan']) ? $data['jurusan'] : []) . '</li>';
        echo '<li>Mahasiswa akademik: ' . count(isset($data['mahasiswa_akademik']) ? $data['mahasiswa_akademik'] : []) . '</li>';
        echo '<li>Penerbit: ' . count(isset($data['penerbit']) ? $data['penerbit'] : []) . '</li>';
        echo '<li>Pengarang: ' . count(isset($data['pengarang']) ? $data['pengarang'] : []) . '</li>';
        echo '<li>Buku: ' . count(isset($data['buku']) ? $data['buku'] : []) . '</li>';
        echo '</ul>';
        echo '<p><a href="' . BASEURL . '/akademik" class="btn btn-primary">Lihat Data Akademik</a> <a href="' . BASEURL . '/buku" class="btn btn-primary">Lihat Daftar Buku</a></p>';
    }

    private function kosongkan() {
        $data = Schema::ambil();
        foreach ($this->tabelData as $tabel) {
            $data[$tabel] = [];
        }
        Schema::simpan($data);
    }
}