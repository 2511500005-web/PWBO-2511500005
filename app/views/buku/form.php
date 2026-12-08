<?php $err = $data['errors']; $old = $data['old']; ?>

<h3><?php echo e($data['judul']); ?></h3>

<?php if (isset($err['umum'])) : ?>
    <div class="alert alert-danger"><?php echo e($err['umum']); ?></div>
<?php endif; ?>

<form method="POST" action="<?php echo e($data['action']); ?>">
    <input type="hidden" name="csrf" value="<?php echo e($data['csrf']); ?>">

    <div class="form-group">
        <label for="judul">Judul Buku</label>
        <input type="text" id="judul" name="judul" maxlength="200" value="<?php echo e($old['judul']); ?>" class="form-control<?php echo isset($err['judul']) ? ' is-invalid' : ''; ?>">
        <?php if (isset($err['judul'])) : ?><div class="invalid-feedback"><?php echo e($err['judul']); ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" maxlength="20" value="<?php echo e($old['isbn']); ?>" class="form-control<?php echo isset($err['isbn']) ? ' is-invalid' : ''; ?>">
        <?php if (isset($err['isbn'])) : ?><div class="invalid-feedback"><?php echo e($err['isbn']); ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="pengarang_id">Pengarang</label>
        <select id="pengarang_id" name="pengarang_id" class="form-control<?php echo isset($err['pengarang_id']) ? ' is-invalid' : ''; ?>">
            <option value="">-- Pilih Pengarang --</option>
            <?php foreach ($data['pengarang'] as $p) : ?>
                <option value="<?php echo e($p->id); ?>"<?php echo ((string) $old['pengarang_id'] === (string) $p->id) ? ' selected' : ''; ?>><?php echo e($p->nama); ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($err['pengarang_id'])) : ?><div class="invalid-feedback"><?php echo e($err['pengarang_id']); ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="penerbit_id">Penerbit</label>
        <select id="penerbit_id" name="penerbit_id" class="form-control<?php echo isset($err['penerbit_id']) ? ' is-invalid' : ''; ?>">
            <option value="">-- Pilih Penerbit --</option>
            <?php foreach ($data['penerbit'] as $p) : ?>
                <option value="<?php echo e($p->id); ?>"<?php echo ((string) $old['penerbit_id'] === (string) $p->id) ? ' selected' : ''; ?>><?php echo e($p->nama); ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($err['penerbit_id'])) : ?><div class="invalid-feedback"><?php echo e($err['penerbit_id']); ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" class="form-control<?php echo isset($err['kategori']) ? ' is-invalid' : ''; ?>">
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($data['kategori'] as $k) : ?>
                <option value="<?php echo e($k); ?>"<?php echo ($old['kategori'] === $k) ? ' selected' : ''; ?>><?php echo e($k); ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($err['kategori'])) : ?><div class="invalid-feedback"><?php echo e($err['kategori']); ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="tahun_terbit">Tahun Terbit</label>
        <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2026" value="<?php echo e($old['tahun_terbit']); ?>" class="form-control<?php echo isset($err['tahun_terbit']) ? ' is-invalid' : ''; ?>">
        <?php if (isset($err['tahun_terbit'])) : ?><div class="invalid-feedback"><?php echo e($err['tahun_terbit']); ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" max="9999" value="<?php echo e($old['stok']); ?>" class="form-control<?php echo isset($err['stok']) ? ' is-invalid' : ''; ?>">
        <?php if (isset($err['stok'])) : ?><div class="invalid-feedback"><?php echo e($err['stok']); ?></div><?php endif; ?>
    </div>

    <div class="form-group">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control<?php echo isset($err['deskripsi']) ? ' is-invalid' : ''; ?>"><?php echo e($old['deskripsi']); ?></textarea>
        <?php if (isset($err['deskripsi'])) : ?><div class="invalid-feedback"><?php echo e($err['deskripsi']); ?></div><?php endif; ?>
    </div>

    <button type="submit" class="btn btn-primary"><?php echo $data['mode'] === 'edit' ? 'Perbarui' : 'Simpan'; ?></button>
    <a href="<?php echo BASEURL; ?>/buku" class="btn btn-secondary">Batal</a>
</form>