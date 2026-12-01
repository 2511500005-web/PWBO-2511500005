<?php Flasher::flash(); ?>

<div class="d-flex justify-content-between align-items-center">
    <h3><?php echo e($data['judul']); ?></h3>
    <a href="<?php echo BASEURL; ?>/akademik/create" class="btn btn-success">+ Tambah Mahasiswa</a>
</div>

<form method="GET" action="<?php echo BASEURL; ?>/akademik" class="form-cari">
    <input type="text" name="search" value="<?php echo e($data['search']); ?>" class="form-control" placeholder="Cari NIM atau nama...">
    <button type="submit" class="btn btn-primary">Cari</button>
    <?php if ($data['search'] !== '') : ?>
        <a href="<?php echo BASEURL; ?>/akademik" class="btn btn-secondary">Reset</a>
    <?php endif; ?>
</form>

<p class="text-muted">Total <?php echo $data['total']; ?> data. Halaman <?php echo $data['halaman']; ?> dari <?php echo $data['totalHalaman']; ?>.</p>

<div class="table-responsive">
    <table class="tabel">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Jurusan</th>
                <th>Angkatan</th>
                <th>Semester</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($data['mhs']) === 0) : ?>
                <tr>
                    <td colspan="7">Belum ada data mahasiswa.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($data['mhs'] as $i => $mhs) : ?>
                <?php $jurusan = $mhs->jurusan(); ?>
                <tr>
                    <td><?php echo $data['offset'] + $i + 1; ?></td>
                    <td><?php echo e($mhs->nim); ?></td>
                    <td><?php echo e($mhs->nama); ?></td>
                    <td><?php echo e($jurusan ? $jurusan->nama_jurusan : '-'); ?></td>
                    <td><?php echo e($mhs->angkatan); ?></td>
                    <td><?php echo e($mhs->semester); ?></td>
                    <td>
                        <a href="<?php echo BASEURL; ?>/akademik/show/<?php echo e($mhs->id); ?>" class="badge badge-primary badge-pill">Detail</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($data['totalHalaman'] > 1) : ?>
    <div class="pagination-wrap">
        <?php foreach ($data['linkHalaman'] as $l) : ?>
            <a href="<?php echo e($l['url']); ?>" class="page-link<?php echo $l['aktif'] ? ' page-aktif' : ''; ?>"><?php echo $l['nomor']; ?></a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>