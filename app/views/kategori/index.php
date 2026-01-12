<div class="row">
    <div class="col-lg-12">
        <div class="card card-rounded">
            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <h4>Kategori Surat</h4>
                    <a href="<?= $this->base_url('kategori/create') ?>" class="btn btn-primary btn-sm">
                        + Tambah Kategori
                    </a>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Kategori</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($kategori)): ?>
                            <?php $no = 1;
                            foreach ($kategori as $k): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
                                    <td>
                                        <a href="<?= $this->base_url('kategori/edit/' . $k['id_kategori']) ?>">Edit</a> |
                                        <a href="<?= $this->base_url('kategori/delete/' . $k['id_kategori']) ?>"
                                            onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    Data kategori belum ada
                                </td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>