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
        $data['urlSekarang'] = '/akademik?' . http_build_query(['search' => $search, 'page' => $halaman]);
        $data['csrf'] = $this->csrf();

        $this->view('templates/header', $data);
        $this->view('akademik/index', $data);
        $this->view('templates/footer', $data);
    }

    public function show($id) {
        $mhs = MahasiswaAkademik_model::find($id);
        if ($mhs === null) {
            $this->tampilTidakDitemukan($id);
            return;
        }

        $data['judul'] = 'Detail Mahasiswa';
        $data['mhs'] = $mhs;
        $data['csrf'] = $this->csrf();
        $this->view('templates/header', $data);
        $this->view('akademik/show', $data);
        $this->view('templates/footer', $data);
    }

    public function create() {
        $data = $this->siapkanForm('Tambah Mahasiswa', null, BASEURL . '/akademik/store');
        $this->view('templates/header', $data);
        $this->view('akademik/form', $data);
        $this->view('templates/footer', $data);
    }

    public function store() {
        $this->cekMetode('POST', '/akademik/create');
        $this->cekCsrf('/akademik/create');

        $input = $this->ambilInput();
        $errors = $this->validasi($input, null);
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $input;
            $this->redirect('/akademik/create');
        }

        try {
            MahasiswaAkademik_model::create($this->siapkanAtribut($input));
        } catch (Exception $e) {
            $_SESSION['errors'] = ['umum' => $e->getMessage()];
            $_SESSION['old'] = $input;
            $this->redirect('/akademik/create');
        }

        Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        $this->redirect('/akademik');
    }

    public function edit($id) {
        $m = MahasiswaAkademik_model::find($id);
        if ($m === null) {
            $this->tampilTidakDitemukan($id);
            return;
        }

        $data = $this->siapkanForm('Ubah Mahasiswa', $m, BASEURL . '/akademik/update/' . $id);
        $this->view('templates/header', $data);
        $this->view('akademik/form', $data);
        $this->view('templates/footer', $data);
    }

    public function update($id) {
        $this->cekMetode('POST', '/akademik/edit/' . $id);
        $this->cekCsrf('/akademik/edit/' . $id);

        $m = MahasiswaAkademik_model::find($id);
        if ($m === null) {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            $this->redirect('/akademik');
        }

        $input = $this->ambilInput();
        $errors = $this->validasi($input, $id);
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $input;
            $this->redirect('/akademik/edit/' . $id);
        }

        try {
            $m->update($this->siapkanAtribut($input));
        } catch (Exception $e) {
            $_SESSION['errors'] = ['umum' => $e->getMessage()];
            $_SESSION['old'] = $input;
            $this->redirect('/akademik/edit/' . $id);
        }

        Flasher::setFlash('berhasil', 'diubah', 'success');
        $this->redirect('/akademik');
    }

    public function destroy($id) {
        $this->cekMetode('POST', '/akademik');
        $this->cekCsrf('/akademik');

        $jumlah = MahasiswaAkademik_model::destroy($id);
        if ($jumlah > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
        }
        $this->redirectKe('/akademik');
    }

    private function siapkanForm($judul, $m, $action) {
        $old = ['nim' => '', 'nama' => '', 'jurusan_id' => '', 'angkatan' => '', 'semester' => '', 'alamat' => ''];
        if ($m !== null) {
            foreach ($old as $k => $v) {
                $old[$k] = $m->$k;
            }
        }
        if (isset($_SESSION['old'])) {
            $old = array_merge($old, $_SESSION['old']);
            unset($_SESSION['old']);
        }
        $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
        unset($_SESSION['errors']);

        return [
            'judul' => $judul,
            'action' => $action,
            'csrf' => $this->csrf(),
            'jurusan' => Jurusan_model::all(),
            'old' => $old,
            'errors' => $errors,
        ];
    }

    private function ambilInput() {
        return [
            'nim' => $this->ambilPost('nim'),
            'nama' => $this->ambilPost('nama'),
            'jurusan_id' => $this->ambilPost('jurusan_id'),
            'angkatan' => $this->ambilPost('angkatan'),
            'semester' => $this->ambilPost('semester'),
            'alamat' => $this->ambilPost('alamat'),
        ];
    }

    private function siapkanAtribut($input) {
        return [
            'jurusan_id' => (int) $input['jurusan_id'],
            'nim' => $input['nim'],
            'nama' => $input['nama'],
            'angkatan' => (int) $input['angkatan'],
            'semester' => (int) $input['semester'],
            'alamat' => $input['alamat'],
        ];
    }

    private function validasi($input, $id) {
        $errors = [];

        if ($input['nim'] === '') {
            $errors['nim'] = 'NIM wajib diisi.';
        } elseif (strlen($input['nim']) > 20) {
            $errors['nim'] = 'NIM maksimal 20 karakter.';
        } else {
            foreach (MahasiswaAkademik_model::all() as $m) {
                if ((string) $m->nim === $input['nim'] && (string) $m->id !== (string) $id) {
                    $errors['nim'] = 'NIM sudah terdaftar, gunakan NIM lain.';
                    break;
                }
            }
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

    private function tampilTidakDitemukan($id) {
        http_response_code(404);
        $data['judul'] = 'Tidak Ditemukan';
        $data['id'] = $id;
        $this->view('templates/header', $data);
        $this->view('akademik/404', $data);
        $this->view('templates/footer', $data);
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

    private function csrf() {
        if (!isset($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['csrf'];
    }

    private function cekCsrf($path) {
        if (!isset($_POST['csrf'], $_SESSION['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
            Flasher::setFlash('gagal', 'diproses', 'danger');
            $this->redirect($path);
        }
    }

    private function cekMetode($metode, $path) {
        if ($_SERVER['REQUEST_METHOD'] !== $metode) {
            $this->redirect($path);
        }
    }

    private function ambilPost($kunci) {
        return isset($_POST[$kunci]) ? trim($_POST[$kunci]) : '';
    }

    private function redirectKe($default) {
        $ke = $this->ambilPost('kembali');
        $this->redirect(strpos($ke, '/akademik') === 0 ? $ke : $default);
    }

    private function redirect($path) {
        header('Location: ' . BASEURL . $path);
        exit;
    }
}