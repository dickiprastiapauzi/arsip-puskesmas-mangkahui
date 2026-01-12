<?php
require_once __DIR__ . '/Database.php';

class Model
{
    protected $conn;
    protected $table;
    protected $primaryKey = 'id'; // default

    public function __construct()
    {
        $this->conn = Database::getInstance(); // mysqli
    }

    // ================= GET ONE =================
    public function find($id)
    {
        $id = $this->conn->real_escape_string($id);
        return $this->conn
            ->query("SELECT * FROM {$this->table} 
                     WHERE {$this->primaryKey} = '$id'")
            ->fetch_assoc();
    }

    // ================= INSERT =================
    public function insert($data)
    {
        $fields = array_keys($data);
        $values = array_map(
            fn($v) => "'" . $this->conn->real_escape_string($v) . "'",
            array_values($data)
        );

        $fieldList = implode(',', $fields);
        $valueList = implode(',', $values);

        $sql = "INSERT INTO {$this->table} ($fieldList) VALUES ($valueList)";
        return $this->conn->query($sql);
    }

    // ================= LAST INSERT ID =================
    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    // ================= UPDATE =================
    public function update($id, $data)
    {
        $id = $this->conn->real_escape_string($id);

        $set = [];
        foreach ($data as $k => $v) {
            $v = $this->conn->real_escape_string($v);
            $set[] = "$k='$v'";
        }

        $set = implode(',', $set);

        return $this->conn->query(
            "UPDATE {$this->table} 
             SET $set 
             WHERE {$this->primaryKey} = '$id'"
        );
    }

    // ================= DELETE =================
    public function delete($id)
    {
        $id = $this->conn->real_escape_string($id);

        return $this->conn->query(
            "DELETE FROM {$this->table} 
             WHERE {$this->primaryKey} = '$id'"
        );
    }
}
