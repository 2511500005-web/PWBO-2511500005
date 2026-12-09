<?php

class Beranda extends Controller {
    public function index() {
        require_once __DIR__ . '/../models/Buku_model.php';
        require_once __DIR__ . '/../models/Penerbit_model.php';
        require_once __DIR__ . '/../models/Pengarang_model.php';
        require_once __DIR__ . '/../models/MahasiswaAkademik_model.php';
        require_once __DIR__ . '/../models/Jurusan_model.php';

        $data['judul'] = 'Beranda';
        $data['jumlahBuku'] = Buku_model::count();
        $data['jumlahMahasiswa'] = MahasiswaAkademik_model::count();
        $data['jumlahJurusan'] = Jurusan_model::count();
        $data['bukuTerbaru'] = array_slice(Buku_model::all(), 0, 5);

        $this->view('templates/header', $data);
        $this->view('beranda/index', $data);
        $this->view('templates/footer', $data);
    }
}