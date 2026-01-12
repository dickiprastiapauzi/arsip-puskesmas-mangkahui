<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card card-rounded">
            <div class="card-body">

                <!-- HEADER -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title card-title-dash">
                        Edit Arsip Surat Masuk
                    </h4>
                    <a href="<?= $this->base_url('suratmasuk/index') ?>" class="btn btn-secondary btn-sm">
                        <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- FORM -->
                <form method="post"
                    action="<?= $this->base_url('suratmasuk/update/' . $surat['id_suratm']) ?>"
                    enctype="multipart/form-data">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Surat</label>
                            <input type="text"
                                name="no_surat"
                                class="form-control"
                                value="<?= htmlspecialchars($surat['no_surat']) ?>"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Asal Surat</label>
                            <input type="text"
                                name="asal_surat"
                                class="form-control"
                                value="<?= htmlspecialchars($surat['asal_surat']) ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Kategori Surat</label>
                            <select name="id_kategori" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $k): ?>
                                    <option value="<?= $k['id_kategori'] ?>"
                                        <?= $k['id_kategori'] == $surat['id_kategori'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($k['nama_kategori']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Perihal</label>
                            <input type="text"
                                name="perihal"
                                class="form-control"
                                value="<?= htmlspecialchars($surat['perihal']) ?>"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Surat</label>
                            <input type="date"
                                name="tanggal"
                                class="form-control"
                                value="<?= $surat['tanggal'] ?>"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lampiran (PDF/JPG)</label>
                            <input type="file" name="lampiran" class="form-control">

                            <?php if (!empty($surat['lampiran'])): ?>
                                <small class="text-muted">
                                    Lampiran lama:
                                    <a href="<?= $this->base_url('uploads/' . $surat['lampiran']) ?>"
                                        target="_blank">
                                        Lihat
                                    </a>
                                </small>
                            <?php endif; ?>
                        </div>

                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save"></i> Update
                        </button>
                        <button type="reset" class="btn btn-light">
                            Reset
                        </button>
                    </div>

                </form>
                <!-- END FORM -->

            </div>
        </div>
    </div>
</div>