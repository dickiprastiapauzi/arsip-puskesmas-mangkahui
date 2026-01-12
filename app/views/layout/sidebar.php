<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        <li class="nav-item">
            <a class="nav-link" href="<?= $this->base_url('dashboard') ?>">
                <i class="mdi mdi-grid-large menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>

        <li class="nav-item nav-category">Menu Utama</li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $this->base_url('kategori') ?>">
                <i class="menu-icon mdi mdi-folder-outline"></i>
                <span class="menu-title">Kategori Surat</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#persuratan">
                <i class="menu-icon mdi mdi-email-outline"></i>
                <span class="menu-title">Persuratan</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="persuratan">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $this->base_url('suratmasuk') ?>">Surat Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $this->base_url('suratkeluar') ?>">Surat Keluar</a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $this->base_url('laporan') ?>">
                <i class="menu-icon mdi mdi-folder-outline"></i>
                <span class="menu-title">Laporan</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $this->base_url('auth/logout') ?>">
                <i class="mdi mdi-logout"></i>
                <span class="menu-title">Logout</span>
            </a>

        </li>

    </ul>
</nav>