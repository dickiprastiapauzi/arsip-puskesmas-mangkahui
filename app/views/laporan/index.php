        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card card-rounded">
                    <div class="card-body">

                        <form method="post" action="<?= $this->base_url('laporan/generate') ?>" class="mb-4">
                            <div class="row g-2">

                                <div class="col-md-4">
                                    <label>Kategori</label>
                                    <select name="id_kategori" class="form-control">
                                        <option value="">Semua Kategori</option>
                                        <?php foreach ($kategori as $k): ?>
                                            <option value="<?= $k['id_kategori'] ?>">
                                                <?= htmlspecialchars($k['nama_kategori']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" name="tgl_awal" class="form-control" required>
                                </div>

                                <div class="col-md-3">
                                    <label>Tanggal Selesai</label>
                                    <input type="date" name="tgl_akhir" class="form-control" required>
                                </div>

                                <div class="col-md-2 d-grid">
                                    <button class="btn btn-primary mt-4">
                                        <i class="mdi mdi-file-chart"></i> Buat Laporan
                                    </button>
                                </div>

                            </div>
                        </form>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Periode</th>
                                    <th>Kategori</th>
                                    <th>Total Surat</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1;
                                foreach ($laporan as $l): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $l['periode_awal'] ?> s/d <?= $l['periode_akhir'] ?></td>
                                        <td><?= $l['nama_kategori'] ?? 'Semua' ?></td>
                                        <td><strong><?= $l['total_surat'] ?></strong></td>
                                        <td><?= date('d-m-Y H:i', strtotime($l['tanggal_dibuat'])) ?></td>
                                        <td>

                                            <a href="<?= $this->base_url('laporan/exportPdfManual/' . $l['id_laporan']) ?>"
                                                class="btn btn-sm btn-danger">
                                                <i class="mdi mdi-file-pdf"></i> PDF
                                            </a>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
        </div>