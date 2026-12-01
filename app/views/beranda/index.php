<div class="row">
    <div class="col-6">
        <h1>Selamat Datang di Sistem Perpustakaan</h1>
        <p class="text-muted">PWBO Lanjutan, project MVC native dengan penyimpanan JSON.</p>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Menu Utama</h5>
                <p class="card-text">Pilih salah satu menu di bawah ini untuk mulai.</p>
                <a href="<?php echo BASEURL; ?>/mahasiswa" class="btn btn-primary">Data Mahasiswa</a>
                <a href="<?php echo BASEURL; ?>/akademik" class="btn btn-success">Data Akademik</a>
                <a href="<?php echo BASEURL; ?>/pengembalian/tampil" class="btn btn-secondary">Pengembalian Buku</a>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Filter Jurusan</h5>
                <p class="card-text">Lihat mahasiswa berdasarkan jurusan.</p>
                <a href="<?php echo BASEURL; ?>/jurusan" class="btn btn-secondary">Buka Filter Jurusan</a>
            </div>
        </div>
    </div>
</div>