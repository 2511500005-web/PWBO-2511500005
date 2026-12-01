<?php $err = $data['errors']; $old = $data['old']; ?>

<h3><?php echo e($data['judul']); ?></h3>

<?php if (isset($err['umum'])) : ?>
    <div class="alert alert-danger"><?php echo e($err['umum']); ?></div>
<?php endif; ?>

<form method="POST" action="<?php echo BASEURL; ?>/akademik/store">
    <input type="hidden" name="csrf" value="<?php echo e($data['csrf']); ?>">

    <div class="form-group">
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" maxlength="20" value="<?php echo e($old['nim']); ?>" class="form-control<?php echo isset($err['nim']) ? ' is-invalid' : ''; ?>">
        <?php if (isset($err['nim'])) : ?>
            <div class="invalid-feedback"><?php echo e($err['nim']); ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" maxlength="100" value="<?php echo e($old['nama']); ?>" class="form-control<?php echo isset($err['nama']) ? ' is-invalid' : ''; ?>">
        <?php if (isset($err['nama'])) : ?>
            <div class="invalid-feedback"><?php echo e($err['nama']); ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="jurusan_id">Jurusan</label>
        <select id="jurusan_id" name="jurusan_id" class="form-control<?php echo isset($err['jurusan_id']) ? ' is-invalid' : ''; ?>">
            <option value="">-- Pilih Jurusan --</option>
            <?php foreach ($data['jurusan'] as $j) : ?>
                <option value="<?php echo e($j->id); ?>"<?php echo ((string) $old['jurusan_id'] === (string) $j->id) ? ' selected' : ''; ?>><?php echo e($j->nama_jurusan); ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($err['jurusan_id'])) : ?>
            <div class="invalid-feedback"><?php echo e($err['jurusan_id']); ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="angkatan">Angkatan</label>
        <input type="number" id="angkatan" name="angkatan" min="2000" max="2026" placeholder="2022 - 2026" value="<?php echo e($old['angkatan']); ?>" class="form-control<?php echo isset($err['angkatan']) ? ' is-invalid' : ''; ?>">
        <?php if (isset($err['angkatan'])) : ?>
            <div class="invalid-feedback"><?php echo e($err['angkatan']); ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="semester">Semester</label>
        <input type="number" id="semester" name="semester" min="1" max="8" value="<?php echo e($old['semester']); ?>" class="form-control<?php echo isset($err['semester']) ? ' is-invalid' : ''; ?>">
        <?php if (isset($err['semester'])) : ?>
            <div class="invalid-feedback"><?php echo e($err['semester']); ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" class="form-control<?php echo isset($err['alamat']) ? ' is-invalid' : ''; ?>"><?php echo e($old['alamat']); ?></textarea>
        <?php if (isset($err['alamat'])) : ?>
            <div class="invalid-feedback"><?php echo e($err['alamat']); ?></div>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?php echo BASEURL; ?>/akademik" class="btn btn-secondary">Batal</a>
</form>