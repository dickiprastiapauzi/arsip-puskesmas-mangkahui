<div class="row">
    <div class="col-lg-6">
        <div class="card card-rounded">
            <div class="card-body">

                <h4 class="mb-3">Tambah Kategori Surat</h4>

                <form method="post" action="<?= $this->base_url('kategori/store') ?>">
                    <div class="mb-3">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" required>
                    </div>

                    <button class="btn btn-primary">Simpan</button>
                    <a href="<?= $this->base_url('kategori') ?>" class="btn btn-light">Kembali</a>
                </form>

            </div>
        </div>
    </div>
</div>
