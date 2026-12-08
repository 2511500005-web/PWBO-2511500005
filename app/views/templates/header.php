<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman <?php echo e(isset($data['judul']) ? $data['judul'] : ''); ?></title>
    <link rel="stylesheet" href="<?php echo BASEURL; ?>/css/style.css">
</head>
<body data-baseurl="<?php echo BASEURL; ?>">

<?php
$url = isset($_GET['url']) ? $_GET['url'] : '';
$segmen = explode('/', $url);
$controllerAktif = $segmen[0];

$menu = [
    ['nama' => 'Home', 'url' => '', 'aktif' => ($controllerAktif === '' || $controllerAktif === 'home')],
    ['nama' => 'Beranda', 'url' => '/beranda', 'aktif' => ($controllerAktif === 'beranda')],
    ['nama' => 'Mahasiswa', 'url' => '/mahasiswa', 'aktif' => ($controllerAktif === 'mahasiswa')],
    ['nama' => 'Akademik', 'url' => '/akademik', 'aktif' => ($controllerAktif === 'akademik')],
    ['nama' => 'Daftar Buku', 'url' => '/buku', 'aktif' => ($controllerAktif === 'buku')],
    ['nama' => 'Mata Kuliah', 'url' => '/matakuliah/tampil', 'aktif' => ($controllerAktif === 'matakuliah')],
    ['nama' => 'Pengembalian Buku', 'url' => '/pengembalian/tampil', 'aktif' => ($controllerAktif === 'pengembalian')],
    ['nama' => 'Filter Jurusan', 'url' => '/jurusan', 'aktif' => ($controllerAktif === 'jurusan')],
    ['nama' => 'About', 'url' => '/about', 'aktif' => ($controllerAktif === 'about')],
];
?>

<nav class="navbar navbar-expand-lg navbar-light bg-kuning">
    <div class="container">
        <a class="navbar-brand" href="<?php echo BASEURL; ?>">PWBO Lanjutan</a>

        <button class="navbar-toggler" type="button" id="navbarToggler"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="navbar-collapse" id="navbarNav">
            <div class="navbar-nav">
                <?php foreach ($menu as $m) : ?>
                    <a class="nav-link<?php echo $m['aktif'] ? ' active' : ''; ?>" href="<?php echo BASEURL . $m['url']; ?>"><?php echo e($m['nama']); ?><?php echo $m['aktif'] ? ' <span class="sr-only">(current)</span>' : ''; ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container main-content">