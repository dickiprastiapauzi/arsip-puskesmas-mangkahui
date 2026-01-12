<?php
class KategoriSurat extends Model
{
    protected $table = 'kategori_surat';
    protected $primaryKey = 'id_kategori';

    public function getAll()
    {
        $result = $this->conn->query(
            "SELECT * FROM kategori_surat ORDER BY id_kategori DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id)
    {
        return $this->conn
            ->query("SELECT * FROM {$this->table} WHERE id_kategori = $id")
            ->fetch_assoc();
    }

    public function insert($data)
    {
        $nama = $this->conn->real_escape_string($data['nama_kategori']);
        return $this->conn
            ->query("INSERT INTO {$this->table} (nama_kategori) VALUES ('$nama')");
    }

    public function update($id, $data)
    {
        $nama = $this->conn->real_escape_string($data['nama_kategori']);
        return $this->conn
            ->query("UPDATE {$this->table} SET nama_kategori='$nama' WHERE id_kategori = $id");
    }

    public function delete($id)
    {
        return $this->conn
            ->query("DELETE FROM {$this->table} WHERE id_kategori = $id");
    }

    public function isUsed($id)
    {
        $id = (int)$id;
        $sql = "SELECT COUNT(*) AS total FROM surat_masuk WHERE id_kategori = $id";
        $result = $this->conn->query($sql)->fetch_assoc();
        return $result['total'] > 0;
    }
}
