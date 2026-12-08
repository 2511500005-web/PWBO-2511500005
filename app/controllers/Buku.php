<?php

class Buku extends Controller {
    private $perHalaman = 10;
    private $daftarKategori = ['Sains', 'Pengetahuan Umum', 'Komik', 'Hiburan', 'Pembelajaran', 'Agama', 'Sejarah', 'Teknologi', 'Novel', 'Biografi'];

    public function __construct() {
        require_once __DIR__ . '/../models/Penerbit_model.php';
        require_once __DIR__ . '/../models/Pengarang_model.php';
        require_once __DIR__ . '/../models/Buku_model.php';
    }

    public function index() {
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
        $halaman = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

        $penerbit = $this->petakan(Penerbit_model::all());
        $pengarang = $this->petakan(Pengarang_model::all());

        $semua = [];
        foreach (Buku_model::all() as $b) {
            if ($kategori !== '' && $b->kategori !== $kategori) {
                continue;
            }
            if ($search !== '') {
                $namaPengarang = isset($pengarang[$b->pengarang_id]) ? $pengarang[$b->pengarang_id]->nama : '';
                $namaPenerbit = isset($penerbit[$b->penerbit_id]) ? $penerbit[$b->penerbit_id]->nama : '';
                if (stripos($b->judul, $search) === false
                    && stripos($b->isbn, $search) === false
                    && stripos($namaPengarang, $search) === false
                    && stripos($namaPenerbit, $search) === false) {
                    continue;
                }
            }
            $semua[] = $b;
        }

        $total = count($semua);
        $totalHalaman = max(1, (int) ceil($total / $this->perHalaman));
        $halaman = min($halaman, $totalHalaman);
        $offset = ($halaman - 1) * $this->perHalaman;

        $baris = [];
        foreach (array_slice($semua, $offset, $this->perHalaman) as $b) {
            $baris[] = [
                'buku' => $b,
                'pengarang' => isset($pengarang[$b->pengarang_id]) ? $pengarang[$b->pengarang_id]->nama : '-',
                'penerbit' => isset($penerbit[$b->penerbit_id]) ? $penerbit[$b->penerbit_id]->nama : '-',
            ];
        }

        $data['judul'] = 'Daftar Buku';
        $data['search'] = $search;
        $data['kategori'] = $kategori;
        $data['daftarKategori'] = $this->daftarKategori;
        $data['baris'] = $baris;
        $data['total'] = $total;
        $data['halaman'] = $halaman;
        $data['totalHalaman'] = $totalHalaman;
        $data['offset'] = $offset;
        $data['linkHalaman'] = $this->linkHalaman($search, $kategori, $halaman, $totalHalaman);
        $data['urlSekarang'] = '/buku?' . http_build_query(['search' => $search, 'kategori' => $kategori, 'page' => $halaman]);
        $data['csrf'] = $this->csrf();

        $this->view('templates/header', $data);
        $this->view('buku/index', $data);
        $this->view('templates/footer', $data);
    }

    public function show($id) {
        $b = Buku_model::find($id);
        if ($b === null) {
            $this->tampilTidakDitemukan($id);
            return;
        }

        $data['judul'] = 'Detail Buku';
        $data['buku'] = $b;
        $data['penerbit'] = Penerbit_model::find($b->penerbit_id);
        $data['pengarang'] = Pengarang_model::find($b->pengarang_id);
        $data['csrf'] = $this->csrf();
        $this->view('templates/header', $data);
        $this->view('buku/show', $data);
        $this->view('templates/footer', $data);
    }

    public function create() {
        $data = $this->siapkanForm('create', 'Tambah Buku', null, BASEURL . '/buku/store');
        $this->view('templates/header', $data);
        $this->view('buku/form', $data);
        $this->view('templates/footer', $data);
    }

    public function store() {
        $this->cekMetode('POST', '/buku/create');
        $this->cekCsrf('/buku/create');

        $input = $this->ambilInput();
        $errors = $this->validasi($input, null);
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $input;
            $this->redirect('/buku/create');
        }

        try {
            Buku_model::create($this->siapkanAtribut($input));
        } catch (Exception $e) {
            $_SESSION['errors'] = ['umum' => $e->getMessage()];
            $_SESSION['old'] = $input;
            $this->redirect('/buku/create');
        }

        Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        $this->redirect('/buku');
    }

    public function edit($id) {
        $b = Buku_model::find($id);
        if ($b === null) {
            $this->tampilTidakDitemukan($id);
            return;
        }

        $data = $this->siapkanForm('edit', 'Ubah Buku', $b, BASEURL . '/buku/update/' . $id);
        $this->view('templates/header', $data);
        $this->view('buku/form', $data);
        $this->view('templates/footer', $data);
    }

    public function update($id) {
        $this->cekMetode('POST', '/buku/edit/' . $id);
        $this->cekCsrf('/buku/edit/' . $id);

        $b = Buku_model::find($id);
        if ($b === null) {
            Flasher::setFlash('gagal', 'diubah', 'danger');
            $this->redirect('/buku');
        }

        $input = $this->ambilInput();
        $errors = $this->validasi($input, $id);
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $input;
            $this->redirect('/buku/edit/' . $id);
        }

        try {
            $b->update($this->siapkanAtribut($input));
        } catch (Exception $e) {
            $_SESSION['errors'] = ['umum' => $e->getMessage()];
            $_SESSION['old'] = $input;
            $this->redirect('/buku/edit/' . $id);
        }

        Flasher::setFlash('berhasil', 'diubah', 'success');
        $this->redirect('/buku');
    }

    public function destroy($id) {
        $this->cekMetode('POST', '/buku');
        $this->cekCsrf('/buku');

        $jumlah = Buku_model::destroy($id);
        if ($jumlah > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
        }
        $this->redirectKe('/buku');
    }

    public function pinjam($id) {
        $this->cekMetode('POST', '/buku');
        $this->cekCsrf('/buku');

        $b = Buku_model::find($id);
        if ($b === null || (int) $b->stok <= 0) {
            Flasher::setFlash('gagal', 'dipinjam', 'danger');
        } else {
            $b->update(['stok' => (int) $b->stok - 1]);
            Flasher::setFlash('berhasil', 'dipinjam', 'success');
        }
        $this->redirectKe('/buku');
    }

    public function kembali($id) {
        $this->cekMetode('POST', '/buku');
        $this->cekCsrf('/buku');

        $b = Buku_model::find($id);
        if ($b === null) {
            Flasher::setFlash('gagal', 'dikembalikan', 'danger');
        } else {
            $b->update(['stok' => (int) $b->stok + 1]);
            Flasher::setFlash('berhasil', 'dikembalikan', 'success');
        }
        $this->redirectKe('/buku');
    }

    private function siapkanForm($mode, $judul, $buku, $action) {
        $old = ['judul' => '', 'pengarang_id' => '', 'penerbit_id' => '', 'kategori' => '', 'tahun_terbit' => '', 'isbn' => '', 'stok' => '', 'deskripsi' => ''];
        if ($buku !== null) {
            foreach ($old as $k => $v) {
                $old[$k] = $buku->$k;
            }
        }
        if (isset($_SESSION['old'])) {
            $old = array_merge($old, $_SESSION['old']);
            unset($_SESSION['old']);
        }
        $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
        unset($_SESSION['errors']);

        return [
            'mode' => $mode,
            'judul' => $judul,
            'action' => $action,
            'csrf' => $this->csrf(),
            'old' => $old,
            'errors' => $errors,
            'penerbit' => Penerbit_model::all(),
            'pengarang' => Pengarang_model::all(),
            'kategori' => $this->daftarKategori,
        ];
    }

    private function ambilInput() {
        return [
            'judul' => $this->ambilPost('judul'),
            'pengarang_id' => $this->ambilPost('pengarang_id'),
            'penerbit_id' => $this->ambilPost('penerbit_id'),
            'kategori' => $this->ambilPost('kategori'),
            'tahun_terbit' => $this->ambilPost('tahun_terbit'),
            'isbn' => $this->ambilPost('isbn'),
            'stok' => $this->ambilPost('stok'),
            'deskripsi' => $this->ambilPost('deskripsi'),
        ];
    }

    private function siapkanAtribut($input) {
        return [
            'judul' => $input['judul'],
            'pengarang_id' => (int) $input['pengarang_id'],
            'penerbit_id' => (int) $input['penerbit_id'],
            'kategori' => $input['kategori'],
            'tahun_terbit' => (int) $input['tahun_terbit'],
            'isbn' => $input['isbn'],
            'stok' => (int) $input['stok'],
            'deskripsi' => $input['deskripsi'],
        ];
    }

    private function validasi($input, $id) {
        $errors = [];

        if ($input['judul'] === '') {
            $errors['judul'] = 'Judul wajib diisi.';
        } elseif (strlen($input['judul']) > 200) {
            $errors['judul'] = 'Judul maksimal 200 karakter.';
        }

        if ($input['isbn'] === '') {
            $errors['isbn'] = 'ISBN wajib diisi.';
        } elseif (strlen($input['isbn']) > 20) {
            $errors['isbn'] = 'ISBN maksimal 20 karakter.';
        } else {
            foreach (Buku_model::all() as $b) {
                if ((string) $b->isbn === $input['isbn'] && (string) $b->id !== (string) $id) {
                    $errors['isbn'] = 'ISBN sudah terdaftar, gunakan ISBN lain.';
                    break;
                }
            }
        }

        if ($input['pengarang_id'] === '' || Pengarang_model::find($input['pengarang_id']) === null) {
            $errors['pengarang_id'] = 'Pengarang wajib dipilih.';
        }

        if ($input['penerbit_id'] === '' || Penerbit_model::find($input['penerbit_id']) === null) {
            $errors['penerbit_id'] = 'Penerbit wajib dipilih.';
        }

        if (!in_array($input['kategori'], $this->daftarKategori, true)) {
            $errors['kategori'] = 'Kategori wajib dipilih.';
        }

        if (!ctype_digit($input['tahun_terbit']) || (int) $input['tahun_terbit'] < 1900 || (int) $input['tahun_terbit'] > 2026) {
            $errors['tahun_terbit'] = 'Tahun terbit antara 1900 dan 2026.';
        }

        if (!ctype_digit($input['stok']) || (int) $input['stok'] > 9999) {
            $errors['stok'] = 'Stok harus angka 0 sampai 9999.';
        }

        if (strlen($input['deskripsi']) > 1000) {
            $errors['deskripsi'] = 'Deskripsi maksimal 1000 karakter.';
        }

        return $errors;
    }

    private function petakan($list) {
        $hasil = [];
        foreach ($list as $item) {
            $hasil[$item->id] = $item;
        }
        return $hasil;
    }

    private function tampilTidakDitemukan($id) {
        http_response_code(404);
        $data['judul'] = 'Tidak Ditemukan';
        $data['id'] = $id;
        $this->view('templates/header', $data);
        $this->view('buku/404', $data);
        $this->view('templates/footer', $data);
    }

    private function linkHalaman($search, $kategori, $halaman, $totalHalaman) {
        $link = [];
        for ($i = 1; $i <= $totalHalaman; $i++) {
            $link[] = [
                'nomor' => $i,
                'url' => BASEURL . '/buku?' . http_build_query(['search' => $search, 'kategori' => $kategori, 'page' => $i]),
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
        $this->redirect(strpos($ke, '/buku') === 0 ? $ke : $default);
    }

    private function redirect($path) {
        header('Location: ' . BASEURL . $path);
        exit;
    }
}