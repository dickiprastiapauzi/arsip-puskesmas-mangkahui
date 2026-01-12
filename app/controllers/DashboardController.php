<?php
require_once '../app/models/SuratMasuk.php';
require_once '../app/models/SuratKeluar.php';

class DashboardController extends Controller
{
    public function index()
    {
        $suratMasuk  = new SuratMasuk();
        $suratKeluar = new SuratKeluar();

        $data['total_surat_masuk']  = $suratMasuk->countAll();
        $data['total_surat_keluar'] = $suratKeluar->countAll();

        $this->view('dashboard/index', $data);
    }
}
