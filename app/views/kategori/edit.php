<div class="row">
    <div class="col-lg-6">
        <div class="card card-rounded">
            <div class="card-body">

                <h4 class="mb-3">Edit Kategori Surat</h4>

                <form method="post" action="<?= $this->base_url('kategori/update/' . $kategori['id_kategori']) ?>">
                    <div class="mb-3">
                        <label>Nama Kategori</label>
                        <input type="text"
                            name="nama_kategori"
                            class="form-control"
                            value="<?= htmlspecialchars($kategori['nama_kategori']) ?>"
                            required>
                    </div>

                    <button class="btn btn-primary">Update</button>
                    <a href="<?= $this->base_url('kategori') ?>" class="btn btn-light">Kembali</a>
                </form>

            </div>
        </div>
    </div>
</div>