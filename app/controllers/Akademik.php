<?php

class Akademik extends Controller {
    private $perHalaman = 10;

    public function __construct() {
        require_once __DIR__ . '/../models/Jurusan_model.php';
        require_once __DIR__ . '/../models/MahasiswaAkademik_model.php';
    }

    public function index() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $halaman = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

        $semua = MahasiswaAkademik_model::all();
        if ($search !== '') {
            $semua = array_values(array_filter($semua, function ($m) use ($search) {
                return stripos((string) $m->nim, $search) !== false || stripos((string) $m->nama, $search) !== false;
            }));
        }

        $total = count($semua);
        $totalHalaman = max(1, (int) ceil($total / $this->perHalaman));
        $halaman = min($halaman, $totalHalaman);
        $offset = ($halaman - 1) * $this->perHalaman;

        $data['judul'] = 'Data Mahasiswa Akademik';
        $data['search'] = $search;
        $data['mhs'] = array_slice($semua, $offset, $this->perHalaman);
        $data['total'] = $total;
        $data['halaman'] = $halaman;
        $data['totalHalaman'] = $totalHalaman;
        $data['offset'] = $offset;
        $data['linkHalaman'] = $this->linkHalaman($search, $halaman, $totalHalaman);

        $this->view('templates/header', $data);
        $this->view('akademik/index', $data);
        $this->view('templates/footer', $data);
    }

    public function show($id) {
        $mhs = MahasiswaAkademik_model::find($id);

        if ($mhs === null) {
            http_response_code(404);
            $data['judul'] = 'Tidak Ditemukan';
            $data['id'] = $id;
            $this->view('templates/header', $data);
            $this->view('akademik/404', $data);
            $this->view('templates/footer', $data);
            return;
        }

        $data['judul'] = 'Detail Mahasiswa';
        $data['mhs'] = $mhs;
        $this->view('templates/header', $data);
        $this->view('akademik/show', $data);
        $this->view('templates/footer', $data);
    }

    public function create() {
        if (!isset($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }

        $data['judul'] = 'Tambah Mahasiswa';
        $data['csrf'] = $_SESSION['csrf'];
        $data['jurusan'] = Jurusan_model::all();
        $data['errors'] = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
        $data['old'] = array_merge([
            'nim' => '',
            'nama' => '',
            'jurusan_id' => '',
            'angkatan' => '',
            'semester' => '',
            'alamat' => '',
        ], isset($_SESSION['old']) ? $_SESSION['old'] : []);
        unset($_SESSION['errors'], $_SESSION['old']);

        $this->view('templates/header', $data);
        $this->view('akademik/create', $data);
        $this->view('templates/footer', $data);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/akademik/create');
        }

        if (!isset($_POST['csrf'], $_SESSION['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
            $this->redirect('/akademik/create');
        }

        $input = [
            'nim' => $this->ambilPost('nim'),
            'nama' => $this->ambilPost('nama'),
            'jurusan_id' => $this->ambilPost('jurusan_id'),
            'angkatan' => $this->ambilPost('angkatan'),
            'semester' => $this->ambilPost('semester'),
            'alamat' => $this->ambilPost('alamat'),
        ];

        $errors = $this->validasi($input);
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $input;
            $this->redirect('/akademik/create');
        }

        try {
            MahasiswaAkademik_model::create([
                'jurusan_id' => (int) $input['jurusan_id'],
                'nim' => $input['nim'],
                'nama' => $input['nama'],
                'angkatan' => (int) $input['angkatan'],
                'semester' => (int) $input['semester'],
                'alamat' => $input['alamat'],
            ]);
        } catch (Exception $e) {
            $_SESSION['errors'] = ['umum' => $e->getMessage()];
            $_SESSION['old'] = $input;
            $this->redirect('/akademik/create');
        }

        Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        $this->redirect('/akademik');
    }

    private function validasi($input) {
        $errors = [];

        if ($input['nim'] === '') {
            $errors['nim'] = 'NIM wajib diisi.';
        } elseif (strlen($input['nim']) > 20) {
            $errors['nim'] = 'NIM maksimal 20 karakter.';
        } elseif (!empty(MahasiswaAkademik_model::where('nim', $input['nim']))) {
            $errors['nim'] = 'NIM sudah terdaftar, gunakan NIM lain.';
        }

        if ($input['nama'] === '') {
            $errors['nama'] = 'Nama wajib diisi.';
        } elseif (strlen($input['nama']) > 100) {
            $errors['nama'] = 'Nama maksimal 100 karakter.';
        }

        if ($input['jurusan_id'] === '') {
            $errors['jurusan_id'] = 'Jurusan wajib dipilih.';
        } elseif (Jurusan_model::find($input['jurusan_id']) === null) {
            $errors['jurusan_id'] = 'Jurusan yang dipilih tidak valid.';
        }

        if (!ctype_digit($input['angkatan']) || (int) $input['angkatan'] < 2000 || (int) $input['angkatan'] > 2026) {
            $errors['angkatan'] = 'Angkatan harus antara 2000 dan 2026.';
        }

        if (!ctype_digit($input['semester']) || (int) $input['semester'] < 1 || (int) $input['semester'] > 8) {
            $errors['semester'] = 'Semester harus antara 1 dan 8.';
        }

        if (strlen($input['alamat']) > 255) {
            $errors['alamat'] = 'Alamat maksimal 255 karakter.';
        }

        return $errors;
    }

    private function linkHalaman($search, $halaman, $totalHalaman) {
        $link = [];
        for ($i = 1; $i <= $totalHalaman; $i++) {
            $link[] = [
                'nomor' => $i,
                'url' => BASEURL . '/akademik?' . http_build_query(['search' => $search, 'page' => $i]),
                'aktif' => ($i === $halaman),
            ];
        }
        return $link;
    }

    private function ambilPost($kunci) {
        return isset($_POST[$kunci]) ? trim($_POST[$kunci]) : '';
    }

    private function redirect($path) {
        header('Location: ' . BASEURL . $path);
        exit;
    }
}