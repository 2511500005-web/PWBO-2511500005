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

<p class="mt-4">
    <a href="<?php echo BASEURL; ?>/akademik" class="btn btn-secondary">Kembali</a>
</p>