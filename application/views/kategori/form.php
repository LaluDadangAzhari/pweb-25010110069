<?php
// Nilai awal: kosong saat tambah, data lama saat ubah
$nilai = $kategori ?: [
    'kategori_name'       => '',
    'kategori_keterangan' => '',
];
?>
<div class="card">
    <?= form_open($action, ['id' => 'form-kategori']) ?>
    <div class="card-body">
        <div class="mb-3">
            <label for="kategori_name" class="form-label">Nama Kategori</label>
            <input type="text" id="kategori_name" name="kategori_name"
                   class="form-control <?= form_error('kategori_name') ? 'is-invalid' : '' ?>"
                   value="<?= set_value('kategori_name', $nilai['kategori_name']) ?>"
                   required minlength="3" maxlength="50">
            <?= form_error('kategori_name', '<div class="invalid-feedback" id="kategori_name-error">', '</div>') ?>
        </div>

        <div class="mb-3">
            <label for="kategori_keterangan" class="form-label">Keterangan
                <small class="text-body-secondary">(boleh kosong)</small></label>
            <textarea id="kategori_keterangan" name="kategori_keterangan" rows="3"
                      class="form-control <?= form_error('kategori_keterangan') ? 'is-invalid' : '' ?>"
                      maxlength="255"><?= set_value('kategori_keterangan', (string) $nilai['kategori_keterangan']) ?></textarea>
            <?= form_error('kategori_keterangan', '<div class="invalid-feedback" id="kategori_keterangan-error">', '</div>') ?>
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
        </button>
        <a href="<?= site_url('kategori') ?>" class="btn btn-secondary">Batal</a>
    </div>
    <?= form_close() ?>
</div>