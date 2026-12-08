<?php $b = $data['buku']; $pb = $data['penerbit']; $pg = $data['pengarang']; ?>

<h3><?php echo e($data['judul']); ?></h3>

<table class="tabel">
    <tbody>
        <tr>
            <th width="180">ISBN</th>
            <td><?php echo e($b->isbn); ?></td>
        </tr>
        <tr>
            <th>Judul</th>
            <td><?php echo e($b->judul); ?></td>
        </tr>
        <tr>
            <th>Pengarang</th>
            <td>
                <?php echo e($pg ? $pg->nama : '-'); ?>
                <br><small class="text-muted"><?php echo e($pg ? $pg->alamat : ''); ?></small>
            </td>
        </tr>
        <tr>
            <th>Penerbit</th>
            <td>
                <?php echo e($pb ? $pb->nama : '-'); ?>
                <br><small class="text-muted"><?php echo e($pb ? $pb->alamat : ''); ?></small>
            </td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td><?php echo e($b->kategori); ?></td>
        </tr>
        <tr>
            <th>Tahun Terbit</th>
            <td><?php echo e($b->tahun_terbit); ?></td>
        </tr>
        <tr>
            <th>Stok</th>
            <td><?php echo e($b->stok); ?></td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td><?php echo e($b->deskripsi ? $b->deskripsi : '-'); ?></td>
        </tr>
    </tbody>
</table>

<div class="mt-4">
    <a href="<?php echo BASEURL; ?>/buku" class="btn btn-secondary">Kembali</a>
    <a href="<?php echo BASEURL; ?>/buku/edit/<?php echo e($b->id); ?>" class="btn btn-success">Edit</a>
    <form method="POST" action="<?php echo BASEURL; ?>/buku/pinjam/<?php echo e($b->id); ?>" class="d-inline">
        <input type="hidden" name="csrf" value="<?php echo e($data['csrf']); ?>">
        <input type="hidden" name="kembali" value="">
        <button type="submit" class="btn btn-warning">Pinjam</button>
    </form>
    <form method="POST" action="<?php echo BASEURL; ?>/buku/kembali/<?php echo e($b->id); ?>" class="d-inline">
        <input type="hidden" name="csrf" value="<?php echo e($data['csrf']); ?>">
        <input type="hidden" name="kembali" value="">
        <button type="submit" class="btn btn-info">Terima Kembali</button>
    </form>
    <form method="POST" action="<?php echo BASEURL; ?>/buku/destroy/<?php echo e($b->id); ?>" class="d-inline" onsubmit="return confirm('Hapus buku ini?');">
        <input type="hidden" name="csrf" value="<?php echo e($data['csrf']); ?>">
        <input type="hidden" name="kembali" value="">
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
</div>