<?php Flasher::flash(); ?>

<div class="d-flex justify-content-between align-items-center">
    <h3><?php echo e($data['judul']); ?></h3>
    <a href="<?php echo BASEURL; ?>/buku/create" class="btn btn-success">+ Tambah Buku</a>
</div>

<form method="GET" action="<?php echo BASEURL; ?>/buku" class="form-cari">
    <input type="text" name="search" value="<?php echo e($data['search']); ?>" class="form-control" placeholder="Cari judul, ISBN, pengarang, atau penerbit...">
    <select name="kategori" class="form-control" style="max-width: 200px;">
        <option value="">Semua Kategori</option>
        <?php foreach ($data['daftarKategori'] as $k) : ?>
            <option value="<?php echo e($k); ?>"<?php echo ($data['kategori'] === $k) ? ' selected' : ''; ?>><?php echo e($k); ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary">Cari</button>
    <?php if ($data['search'] !== '' || $data['kategori'] !== '') : ?>
        <a href="<?php echo BASEURL; ?>/buku" class="btn btn-secondary">Reset</a>
    <?php endif; ?>
</form>

<p class="text-muted">Total <?php echo number_format($data['total']); ?> buku. Halaman <?php echo $data['halaman']; ?> dari <?php echo $data['totalHalaman']; ?>.</p>

<div class="table-responsive">
    <table class="tabel">
        <thead>
            <tr>
                <th>No</th>
                <th>ISBN</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Kategori</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($data['baris']) === 0) : ?>
                <tr>
                    <td colspan="9">Belum ada data buku.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($data['baris'] as $i => $r) : $b = $r['buku']; ?>
                <tr>
                    <td><?php echo $data['offset'] + $i + 1; ?></td>
                    <td><?php echo e($b->isbn); ?></td>
                    <td><?php echo e($b->judul); ?></td>
                    <td><?php echo e($r['pengarang']); ?></td>
                    <td><?php echo e($r['penerbit']); ?></td>
                    <td><?php echo e($b->kategori); ?></td>
                    <td><?php echo e($b->tahun_terbit); ?></td>
                    <td><?php echo e($b->stok); ?></td>
                    <td class="aksi">
                        <a href="<?php echo BASEURL; ?>/buku/show/<?php echo e($b->id); ?>" class="badge badge-primary badge-pill">Detail</a>
                        <a href="<?php echo BASEURL; ?>/buku/edit/<?php echo e($b->id); ?>" class="badge badge-success badge-pill ml-1">Edit</a>
                        <form method="POST" action="<?php echo BASEURL; ?>/buku/pinjam/<?php echo e($b->id); ?>" class="d-inline">
                            <input type="hidden" name="csrf" value="<?php echo e($data['csrf']); ?>">
                            <input type="hidden" name="kembali" value="<?php echo e($data['urlSekarang']); ?>">
                            <button type="submit" class="badge badge-warning badge-pill btn-reset ml-1">Pinjam</button>
                        </form>
                        <form method="POST" action="<?php echo BASEURL; ?>/buku/kembali/<?php echo e($b->id); ?>" class="d-inline">
                            <input type="hidden" name="csrf" value="<?php echo e($data['csrf']); ?>">
                            <input type="hidden" name="kembali" value="<?php echo e($data['urlSekarang']); ?>">
                            <button type="submit" class="badge badge-info badge-pill btn-reset ml-1">Terima</button>
                        </form>
                        <form method="POST" action="<?php echo BASEURL; ?>/buku/destroy/<?php echo e($b->id); ?>" class="d-inline" onsubmit="return confirm('Hapus buku ini?');">
                            <input type="hidden" name="csrf" value="<?php echo e($data['csrf']); ?>">
                            <input type="hidden" name="kembali" value="<?php echo e($data['urlSekarang']); ?>">
                            <button type="submit" class="badge badge-danger badge-pill btn-reset ml-1">Hapus</button>
                        </form>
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