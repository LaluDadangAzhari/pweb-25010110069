<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Kategori</h3>
        <div class="card-tools">
            <a href="<?= site_url('kategori/create') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Data
            </a>
        </div>
    </div>
    <div class="card-body">
        <table id="tabel-data" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Keterangan</th>
                    <th>Jumlah Produk</th>
                    <th class="tanpa-urut">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kategori as $key => $kat) : ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= html_escape($kat['kategori_name']) ?></td>
                        <td><?= html_escape($kat['kategori_keterangan'] ?: '-') ?></td>
                        <td><?= html_escape($kat['jumlah_produk']) ?></td>
                        <td>
                            <a href="<?= site_url('kategori/edit/' . $kat['kategori_id']) ?>" class="btn btn-sm btn-warning" title="Ubah">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <?= form_open('kategori/delete/' . $kat['kategori_id'], ['class' => 'd-inline form-hapus']) ?>
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>