<h1>Selamat Datang di Situs Web Perpustakaan Kampus AtmaJaya Pangkalpinang</h1>
<p class="text-muted">.</p>

<div class="row mt-4">
    <div class="col-6">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?php echo number_format($data['jumlahBuku']); ?> Buku</h5>
                <p class="card-text">Koleksi buku dari berbagai kategori.</p>
                <a href="<?php echo BASEURL; ?>/buku" class="btn btn-primary">Daftar Buku</a>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?php echo number_format($data['jumlahMahasiswa']); ?> Mahasiswa Akademik</h5>
                <p class="card-text">Data mahasiswa beserta jurusan dan semester.</p>
                <a href="<?php echo BASEURL; ?>/akademik" class="btn btn-success">Data Akademik</a>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?php echo number_format($data['jumlahJurusan']); ?> Jurusan</h5>
                <p class="card-text">Lihat mahasiswa berdasarkan jurusan.</p>
                <a href="<?php echo BASEURL; ?>/jurusan" class="btn btn-secondary">Filter Jurusan</a>
            </div>
        </div>
    </div>

    <div class="col-6">
        <h5>Buku Terbaru</h5>
        <div class="table-responsive">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['bukuTerbaru'] as $b) : $pg = $b->pengarang(); ?>
                        <tr>
                            <td><?php echo e($b->judul); ?></td>
                            <td><?php echo e($pg ? $pg->nama : '-'); ?></td>
                            <td><?php echo e($b->kategori); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>