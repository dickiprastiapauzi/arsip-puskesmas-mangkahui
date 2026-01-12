<div class="row mt-4">

    <!-- SURAT MASUK -->
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card card-rounded shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1">Total Surat Masuk</p>
                    <h2 class="fw-bold text-success"><?= $total_surat_masuk ?></h2>
                    <span class="badge badge-opacity-success">
                        Arsip Surat Masuk
                    </span>
                </div>
                <div class="icon-big text-success">
                    <i class="mdi mdi-email-receive"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- SURAT KELUAR -->
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card card-rounded shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted mb-1">Total Surat Keluar</p>
                    <h2 class="fw-bold text-primary"><?= $total_surat_keluar ?></h2>
                    <span class="badge badge-opacity-primary">
                        Arsip Surat Keluar
                    </span>
                </div>
                <div class="icon-big text-primary">
                    <i class="mdi mdi-email-send"></i>
                </div>
            </div>
        </div>
    </div>

</div>
