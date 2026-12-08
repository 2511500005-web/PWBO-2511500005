<?php $mhs = $data['mhs']; $jurusan = $mhs->jurusan(); ?>

<h3><?php echo e($data['judul']); ?></h3>

<table class="tabel">
    <tbody>
        <tr>
            <th width="180">NIM</th>
            <td><?php echo e($mhs->nim); ?></td>
        </tr>
        <tr>
            <th>Nama</th>
            <td><?php echo e($mhs->nama); ?></td>
        </tr>
        <tr>
            <th>Jurusan</th>
            <td><?php echo e($jurusan ? $jurusan->nama_jurusan : '-'); ?></td>
        </tr>
        <tr>
            <th>Angkatan</th>
            <td><?php echo e($mhs->angkatan); ?></td>
        </tr>
        <tr>
            <th>Semester</th>
            <td><?php echo e($mhs->semester); ?></td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td><?php echo e($mhs->alamat ? $mhs->alamat : '-'); ?></td>
        </tr>
    </tbody>
</table>

<div class="mt-4">
    <a href="<?php echo BASEURL; ?>/akademik" class="btn btn-secondary">Kembali</a>
    <a href="<?php echo BASEURL; ?>/akademik/edit/<?php echo e($mhs->id); ?>" class="btn btn-success">Edit</a>
    <form method="POST" action="<?php echo BASEURL; ?>/akademik/destroy/<?php echo e($mhs->id); ?>" class="d-inline" onsubmit="return confirm('Hapus data mahasiswa ini?');">
        <input type="hidden" name="csrf" value="<?php echo e($data['csrf']); ?>">
        <input type="hidden" name="kembali" value="">
        <button type="submit" class="btn btn-danger">Hapus</button>
    </form>
</div>