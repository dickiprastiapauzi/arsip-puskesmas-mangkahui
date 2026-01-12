<?php
class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';
    protected $primaryKey = 'id_suratk';

    public function find($id)
    {
        return $this->conn
            ->query("SELECT * FROM {$this->table} WHERE id_suratk = $id")
            ->fetch_assoc();
    }

    public function update($id, $data)
    {
        $set = [];
        foreach ($data as $key => $val) {
            $set[] = "$key='$val'";
        }
        $set = implode(',', $set);

        return $this->conn->query(
            "UPDATE {$this->table} SET $set WHERE id_suratk = $id"
        );
    }

    public function delete($id)
    {
        return $this->conn->query(
            "DELETE FROM {$this->table} WHERE id_suratk = $id"
        );
    }

    public function getAll()
    {
        $sql = "
            SELECT sk.*, ks.nama_kategori
            FROM surat_keluar sk
            LEFT JOIN kategori_surat ks 
                ON sk.id_kategori = ks.id_kategori
            ORDER BY sk.id_suratk DESC
        ";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    public function getAllWithLampiran()
    {
        $sql = "
            SELECT 
                sk.*,
                ks.nama_kategori,
                GROUP_CONCAT(ls.nama_file SEPARATOR ', ') AS lampiran
            FROM surat_keluar sk
            LEFT JOIN kategori_surat ks ON sk.id_kategori = ks.id_kategori
            LEFT JOIN lampiran ls ON sk.id_suratk = ls.id_suratk
            GROUP BY sk.id_suratk
            ORDER BY sk.id_suratk DESC
        ";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getFiltered($keyword, $id_kategori, $tgl_awal, $tgl_akhir)
    {
        $sql = "
        SELECT 
            sk.*,
            ks.nama_kategori,
            GROUP_CONCAT(ls.nama_file SEPARATOR ',') AS lampiran
        FROM surat_keluar sk
        LEFT JOIN kategori_surat ks ON sk.id_kategori = ks.id_kategori
        LEFT JOIN lampiran ls ON sk.id_suratk = ls.id_suratk
        WHERE 1=1
    ";

        if (!empty($keyword)) {
            $sql .= "
            AND (
                sk.no_surat LIKE '%$keyword%' OR
                sk.tujuan LIKE '%$keyword%' OR
                sk.perihal LIKE '%$keyword%'
            )
        ";
        }

        if (!empty($id_kategori)) {
            $sql .= " AND sk.id_kategori = '$id_kategori'";
        }

        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $sql .= " AND sk.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
        }

        $sql .= "
        GROUP BY sk.id_suratk
        ORDER BY sk.id_suratk DESC
    ";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM surat_keluar");
        return $result->fetch_assoc()['total'];
    }

    public function getForLaporan($id_kategori, $tgl_awal, $tgl_akhir)
    {
        $sql = "
        SELECT 
            sk.*,
            ks.nama_kategori
        FROM surat_keluar sk
        LEFT JOIN kategori_surat ks 
            ON sk.id_kategori = ks.id_kategori
        WHERE sk.id_kategori = '$id_kategori'
        AND sk.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
        ORDER BY sk.tanggal ASC
    ";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}
