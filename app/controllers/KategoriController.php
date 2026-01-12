<?php
require_once '../app/models/KategoriSurat.php';

class KategoriController extends Controller
{
    public function index()
    {
        $model = new KategoriSurat;
        $data['kategori'] = $model->getAll();
        $this->view('kategori/index', $data);
    }

    public function create()
    {
        $this->view('kategori/create');
    }

    public function store()
    {
        $model = new KategoriSurat;
        $model->insert([
            'nama_kategori' => $_POST['nama_kategori']
        ]);

        header('Location: ' . $this->base_url('kategori'));
    }

    public function edit($id)
    {
        $model = new KategoriSurat;
        $data['kategori'] = $model->find($id);
        $this->view('kategori/edit', $data);
    }

    public function update($id)
    {
        $model = new KategoriSurat;
        $model->update($id, [
            'nama_kategori' => $_POST['nama_kategori']
        ]);

        header('Location: ' . $this->base_url('kategori'));
    }

    public function delete($id)
    {
        $model = new KategoriSurat;
        // cek apakah kategori masih dipakai
        if ($model->isUsed($id)) {
            die('Kategori tidak bisa dihapus karena masih digunakan oleh surat');
        }

        $model->delete($id);
        header('Location: ' . $this->base_url('kategori'));
        exit;
    }
}
