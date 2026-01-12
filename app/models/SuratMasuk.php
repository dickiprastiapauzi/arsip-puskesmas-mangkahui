<?php
class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';
    protected $primaryKey = 'id_suratm';


    public function find($id)
    {
        return $this->conn
            ->query("SELECT * FROM {$this->table} WHERE id_suratm = $id")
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
            "UPDATE {$this->table} SET $set WHERE id_suratm = $id"
        );
    }

    public function delete($id)
    {
        return $this->conn->query(
            "DELETE FROM {$this->table} WHERE id_suratm = $id"
        );
    }

    public function getAll()
    {
        $sql = "
            SELECT sm.*, ks.nama_kategori
            FROM surat_masuk sm
            LEFT JOIN kategori_surat ks 
                ON sm.id_kategori = ks.id_kategori
            ORDER BY sm.id_suratm DESC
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
                sm.*,
                ks.nama_kategori,
                GROUP_CONCAT(ls.nama_file SEPARATOR ', ') AS lampiran
            FROM surat_masuk sm
            LEFT JOIN kategori_surat ks ON sm.id_kategori = ks.id_kategori
            LEFT JOIN lampiran ls ON sm.id_suratm = ls.id_suratm
            GROUP BY sm.id_suratm
            ORDER BY sm.id_suratm DESC
        ";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getFiltered($keyword, $id_kategori, $tgl_awal, $tgl_akhir)
    {
        $sql = "
        SELECT 
            sm.*,
            ks.nama_kategori,
            GROUP_CONCAT(ls.nama_file SEPARATOR ',') AS lampiran
        FROM surat_masuk sm
        LEFT JOIN kategori_surat ks ON sm.id_kategori = ks.id_kategori
        LEFT JOIN lampiran ls ON sm.id_suratm = ls.id_suratm
        WHERE 1=1
    ";

        if (!empty($keyword)) {
            $sql .= "
            AND (
                sm.no_surat LIKE '%$keyword%' OR
                sm.asal_surat LIKE '%$keyword%' OR
                sm.perihal LIKE '%$keyword%'
            )
        ";
        }

        if (!empty($id_kategori)) {
            $sql .= " AND sm.id_kategori = '$id_kategori'";
        }

        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $sql .= " AND sm.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
        }

        $sql .= "
        GROUP BY sm.id_suratm
        ORDER BY sm.id_suratm DESC
    ";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function countAll()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM surat_masuk");
        return $result->fetch_assoc()['total'];
    }

    public function countFiltered($id_kategori, $tgl_awal, $tgl_akhir)
    {
        $sql = "SELECT COUNT(*) AS total FROM surat_masuk WHERE 1=1";

        if (!empty($id_kategori)) {
            $sql .= " AND id_kategori = '$id_kategori'";
        }

        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $sql .= " AND tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
        }

        return $this->conn->query($sql)->fetch_assoc()['total'];
    }

    public function getForLaporan($id_kategori, $tgl_awal, $tgl_akhir)
    {
        $sql = "
        SELECT sm.*, ks.nama_kategori
        FROM surat_masuk sm
        LEFT JOIN kategori_surat ks ON sm.id_kategori = ks.id_kategori
        WHERE sm.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
    ";

        if (!empty($id_kategori)) {
            $sql .= " AND sm.id_kategori = '$id_kategori'";
        }

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}
