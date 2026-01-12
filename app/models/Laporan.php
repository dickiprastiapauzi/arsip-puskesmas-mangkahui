<?php
class Laporan extends Model
{
    protected $table = 'laporan_surat';
    protected $primaryKey = 'id_laporan';

    public function insert($data)
    {
        $columns = implode(',', array_keys($data));
        $values  = "'" . implode("','", array_values($data)) . "'";

        return $this->conn->query(
            "INSERT INTO {$this->table} ($columns) VALUES ($values)"
        );
    }

    public function getAll()
    {
        $sql = "
            SELECT ls.*, ks.nama_kategori
            FROM laporan_surat ls
            LEFT JOIN kategori_surat ks ON ls.id_kategori = ks.id_kategori
            ORDER BY ls.tanggal_dibuat DESC
        ";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getSuratGabungan($awal, $akhir, $id_kategori = null)
    {
        $filterKategoriMasuk  = $id_kategori ? "AND sm.id_kategori = '$id_kategori'" : "";
        $filterKategoriKeluar = $id_kategori ? "AND sk.id_kategori = '$id_kategori'" : "";

        $sql = "
            SELECT 
                'Surat Masuk' AS jenis_surat,
                sm.no_surat,
                sm.asal_surat AS pihak,
                ks.nama_kategori,
                sm.perihal,
                sm.tanggal
            FROM surat_masuk sm
            LEFT JOIN kategori_surat ks ON sm.id_kategori = ks.id_kategori
            WHERE sm.tanggal BETWEEN '$awal' AND '$akhir'
            $filterKategoriMasuk

            UNION ALL

            SELECT 
                'Surat Keluar' AS jenis_surat,
                sk.no_surat,
                sk.tujuan AS pihak,
                ks.nama_kategori,
                sk.perihal,
                sk.tanggal
            FROM surat_keluar sk
            LEFT JOIN kategori_surat ks ON sk.id_kategori = ks.id_kategori
            WHERE sk.tanggal BETWEEN '$awal' AND '$akhir'
            $filterKategoriKeluar

            ORDER BY tanggal ASC
        ";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

}
