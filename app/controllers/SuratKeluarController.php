<?php
require_once '../app/models/SuratKeluar.php';
require_once '../app/models/KategoriSurat.php';
require_once '../app/models/Lampiran.php';

class SuratKeluarController extends Controller
{

    public function index()
    {
        $suratModel    = new SuratKeluar();
        $kategoriModel = new KategoriSurat();

        $keyword     = $_GET['keyword']     ?? '';
        $id_kategori = $_GET['id_kategori'] ?? '';
        $tgl_awal    = $_GET['tgl_awal']    ?? '';
        $tgl_akhir   = $_GET['tgl_akhir']   ?? '';

        if ($keyword || $id_kategori || ($tgl_awal && $tgl_akhir)) {
            $data['surat'] = $suratModel->getFiltered(
                $keyword,
                $id_kategori,
                $tgl_awal,
                $tgl_akhir
            );
        } else {
            $data['surat'] = $suratModel->getAllWithLampiran();
        }

        $data['kategori'] = $kategoriModel->getAll();

        $this->view('surat_keluar/index', $data);
    }

    public function create()
    {
        $kategori = new KategoriSurat;
        $data['kategori'] = $kategori->getAll();
        $this->view('surat_keluar/create', $data);
    }


    public function store()
    {

        $model = new Suratkeluar;
        $model->insert([
            'no_surat' => $_POST['no_surat'],
            'tujuan' => $_POST['tujuan'],
            'id_kategori'  => $_POST['id_kategori'],
            'perihal' => $_POST['perihal'],
            'tanggal' => $_POST['tanggal'],
        ]);

        // 3️⃣ AMBIL ID SURAT TERAKHIR
        $surat_id = $model->lastInsertId();

        // 4️⃣ SIMPAN LAMPIRAN (JIKA ADA)
        if (!empty($_FILES['lampiran']['name'])) {

            $lampiranModel = new Lampiran();

            $namaFile = time() . '_' . $_FILES['lampiran']['name'];
            move_uploaded_file(
                $_FILES['lampiran']['tmp_name'],
                'uploads/lampiran/' . $namaFile
            );

            $lampiranModel->insert([
                'id_suratk' => $surat_id,
                'nama_file'      => $namaFile
            ]);
        }

        header('Location: ' . $this->base_url('suratkeluar'));
    }


    public function edit($id)
    {
        $suratModel = new SuratKeluar();
        $kategoriModel = new KategoriSurat();

        $data['surat'] = $suratModel->find($id);     // Data surat
        $data['kategori'] = $kategoriModel->getAll(); // Data kategori untuk dropdown

        $this->view('surat_keluar/edit', $data);
    }


    public function update($id)
    {
        $suratModel    = new SuratKeluar();
        $lampiranModel = new Lampiran();

        // data utama surat
        $data = [
            'no_surat'    => $_POST['no_surat'],
            'tujuan'      => $_POST['tujuan'],
            'id_kategori' => $_POST['id_kategori'],
            'perihal'     => $_POST['perihal'],
            'tanggal'     => $_POST['tanggal']
        ];

        // update surat_keluar
        $suratModel->update($id, $data);

        // simpan lampiran (jika ada)
        if (!empty($_FILES['lampiran']['name'])) {

            $namaFile = time() . '_' . $_FILES['lampiran']['name'];
            move_uploaded_file(
                $_FILES['lampiran']['tmp_name'],
                '../public/uploads/lampiran/' . $namaFile
            );

            $lampiranModel->insert([
                'id_suratk' => $id,
                'nama_file' => $namaFile
            ]);
        }

        header('Location: ' . $this->base_url('suratkeluar'));
        exit;
    }



    public function delete($id)
    {
        $model = new SuratKeluar;
        $model->delete($id);

        header('Location: ' . $this->base_url('suratkeluar'));
        exit;
    }
}
