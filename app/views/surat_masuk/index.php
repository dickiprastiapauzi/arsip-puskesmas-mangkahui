        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card card-rounded">
                    <div class="card-body">

                        <!-- HEADER -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title card-title-dash">
                                Arsip Surat Masuk
                            </h4>
                            <a href="<?= $this->base_url('suratmasuk/create') ?>" class="btn btn-primary btn-sm">
                                <i class="mdi mdi-plus"></i> Tambah Surat
                            </a>
                        </div>
                        <!-- FILTER -->
                        <form method="get" action="<?= $this->base_url('suratmasuk/index') ?>" class="mb-4">
                            <div class="row g-2 align-items-end">

                                <!-- Cari Surat -->
                                <div class="col-md-4">
                                    <label class="form-label">Cari Surat</label>
                                    <input type="text"
                                        name="keyword"
                                        class="form-control"
                                        placeholder="Nomor / Asal / Perihal"
                                        value="<?= $_GET['keyword'] ?? '' ?>">
                                </div>

                                <!-- Filter Kategori -->
                                <div class="col-md-3">
                                    <label class="form-label">Kategori</label>
                                    <select name="id_kategori" class="form-control">
                                        <option value="">-- Semua Kategori --</option>
                                        <?php foreach ($kategori as $k): ?>
                                            <option value="<?= $k['id_kategori'] ?>"
                                                <?= (($_GET['id_kategori'] ?? '') == $k['id_kategori']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($k['nama_kategori']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Tanggal Mulai -->
                                <div class="col-md-2">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date"
                                        name="tgl_awal"
                                        class="form-control"
                                        value="<?= $_GET['tgl_awal'] ?? '' ?>">
                                </div>

                                <!-- Tanggal Selesai -->
                                <div class="col-md-2">
                                    <label class="form-label">Tanggal Selesai</label>
                                    <input type="date"
                                        name="tgl_akhir"
                                        class="form-control"
                                        value="<?= $_GET['tgl_akhir'] ?? '' ?>">
                                </div>

                                <!-- Tombol -->
                                <div class="col-md-1 d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-filter"></i>
                                    </button>
                                </div>

                            </div>
                        </form>


                        <!-- TABLE -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Nomor Surat</th>
                                        <th>Asal Surat</th>
                                        <th>Kategori Surat</th>
                                        <th>Perihal</th>
                                        <th>Lampiran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($surat)): ?>
                                        <?php $no = 1; ?>
                                        <?php foreach ($surat as $s): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= htmlspecialchars($s['no_surat']) ?></td>
                                                <td><?= htmlspecialchars($s['asal_surat']) ?></td>
                                                <td><?= htmlspecialchars($s['nama_kategori'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars($s['perihal']) ?></td>
                                                <td>
                                                    <?php if (!empty($s['lampiran'])): ?>
                                                        <?php foreach (explode(',', $s['lampiran']) as $file): ?>
                                                            <a href="/puskesmas_arsip/public/uploads/lampiran/<?= htmlspecialchars($file) ?>" target="_blank">
                                                                Lihat
                                                            </a><br>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>

                                                <td>
                                                    <a href="<?= $this->base_url('suratmasuk/edit/' . $s['id_suratm']) ?>">Edit</a> |
                                                    <a href="<?= $this->base_url('suratmasuk/delete/' . $s['id_suratm']) ?>"
                                                        onclick="return confirm('Hapus data ini?')">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Data surat masuk belum ada
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>