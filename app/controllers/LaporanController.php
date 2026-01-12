<?php
require_once '../app/models/Laporan.php';
require_once '../app/models/SuratMasuk.php';
require_once '../app/models/KategoriSurat.php';

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = new Laporan();
        $kategori = new KategoriSurat();

        $data['laporan'] = $laporan->getAll();
        $data['kategori'] = $kategori->getAll();

        $this->view('laporan/index', $data);
    }

    public function generate()
    {
        $surat = new SuratMasuk();
        $laporan = new Laporan();

        $id_kategori = $_POST['id_kategori'];
        $tgl_awal    = $_POST['tgl_awal'];
        $tgl_akhir   = $_POST['tgl_akhir'];

        $total = $surat->countFiltered($id_kategori, $tgl_awal, $tgl_akhir);

        $laporan->insert([
            'jenis_laporan' => 'masuk',
            'periode_awal'  => $tgl_awal,
            'periode_akhir' => $tgl_akhir,
            'id_kategori'   => $id_kategori ?: null,
            'total_surat'   => $total,
            'dibuat_oleh'   => 'Admin'
        ]);

        header('Location: ' . $this->base_url('laporan'));
    }



    // public function exportPdfManual($id)
    // {
    //     require_once '../app/models/Laporan.php';
    //     require_once '../app/models/SuratMasuk.php';

    //     $laporanModel = new Laporan();
    //     $suratModel   = new SuratMasuk();

    //     $laporan = $laporanModel->find($id);
    //     $surat   = $suratModel->getForLaporan(
    //         $laporan['id_kategori'],
    //         $laporan['periode_awal'],
    //         $laporan['periode_akhir']
    //     );

    //     // ================= PDF CONTENT =================
    //     $text = "LAPORAN REKAP SURAT MASUK\n";
    //     $text .= "PUSKESMAS MANGKAHUI\n\n";
    //     $text .= "Periode: {$laporan['periode_awal']} s/d {$laporan['periode_akhir']}\n\n";

    //     $no = 1;
    //     foreach ($surat as $s) {
    //         $text .= $no++ . ". ";
    //         $text .= "No Surat: {$s['no_surat']} | ";
    //         $text .= "Asal: {$s['asal_surat']} | ";
    //         $text .= "Perihal: {$s['perihal']} | ";
    //         $text .= "Tanggal: {$s['tanggal']}\n";
    //     }

    //     // ================= RAW PDF =================
    //     $pdf = "%PDF-1.4\n";
    //     $pdf .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
    //     $pdf .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
    //     $pdf .= "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << >> >>\nendobj\n";

    //     $content = "BT /F1 12 Tf 50 750 Td (" .
    //         str_replace(["\\", "(", ")", "\n"], ["\\\\", "\\(", "\\)", ") Tj\n0 -15 Td ("], $text) .
    //         ") Tj ET";

    //     $pdf .= "4 0 obj\n<< /Length " . strlen($content) . " >>\nstream\n$content\nendstream\nendobj\n";
    //     $pdf .= "xref\n0 5\n0000000000 65535 f \n";
    //     $pdf .= "trailer\n<< /Size 5 /Root 1 0 R >>\nstartxref\n";
    //     $pdf .= strlen($pdf) . "\n%%EOF";

    //     header("Content-Type: application/pdf");
    //     header("Content-Disposition: inline; filename=laporan_surat.pdf");
    //     echo $pdf;
    // }

    // public function exportPdfManual($id)
    // {
    //     $laporanModel = new Laporan();
    //     $suratModel   = new SuratMasuk();

    //     $laporan = $laporanModel->find($id);
    //     $surat   = $suratModel->getForLaporan(
    //         $laporan['id_kategori'],
    //         $laporan['periode_awal'],
    //         $laporan['periode_akhir']
    //     );

    //     // kirim data ke view
    //     $data['laporan'] = $laporan;
    //     $data['surat']   = $surat;
    //     $data['title']   = 'Laporan Surat Masuk';

    //     // LOAD VIEW MANUAL (TANPA app.php)
    //     require_once __DIR__ . '/../views/laporan/cetak.php';
    // }

    // public function exportPdfManual($id)
    // {
    //     $laporanModel     = new Laporan();
    //     $suratMasukModel  = new SuratMasuk();
    //     $suratKeluarModel = new SuratKeluar();

    //     // ambil data laporan
    //     $laporan = $laporanModel->find($id);

    //     // ambil surat masuk
    //     $suratMasuk = $suratMasukModel->getForLaporan(
    //         $laporan['id_kategori'],
    //         $laporan['periode_awal'],
    //         $laporan['periode_akhir']
    //     );

    //     // ambil surat keluar
    //     $suratKeluar = $suratKeluarModel->getForLaporan(
    //         $laporan['id_kategori'],
    //         $laporan['periode_awal'],
    //         $laporan['periode_akhir']
    //     );

    //     // kirim ke view
    //     $data['laporan']     = $laporan;
    //     $data['suratMasuk']  = $suratMasuk;
    //     $data['suratKeluar'] = $suratKeluar;
    //     $data['title']       = 'Laporan Surat Masuk & Keluar';

    //     // LOAD VIEW MANUAL (tanpa app.php)
    //     extract($data);
    //     require_once __DIR__ . '/../views/laporan/cetak.php';
    // }

    public function exportPdfManual($id)
    {
        $laporanModel = new Laporan();
        $laporan      = $laporanModel->find($id);

        $surat = $laporanModel->getSuratGabungan(
            $laporan['periode_awal'],
            $laporan['periode_akhir'],
            $laporan['id_kategori']
        );

        $data['laporan'] = $laporan;
        $data['surat']   = $surat;
        $data['title']   = 'Laporan Surat Masuk & Keluar';

        // view khusus cetak TANPA layout app.php
        require_once __DIR__ . '/../views/laporan/cetak.php';
    }
}
