<?php
class User extends Model
{
    protected $table = 'user';

    public function login($username, $password)
    {
        $username = $this->conn->real_escape_string($username);
        $password = $this->conn->real_escape_string($password);

        $sql = "
            SELECT * FROM user
            WHERE username = '$username'
            AND password = '$password'
            LIMIT 1
        ";

        $q = $this->conn->query($sql);

        if ($q && $q->num_rows === 1) {
            return $q->fetch_assoc();
        }

        return false;
    }

    public function register($data)
    {
        return $this->conn->query("
            INSERT INTO user (nama, username, password, role)
            VALUES (
                '{$data['nama']}',
                '{$data['username']}',
                '{$data['password']}',
                'admin'
            )
        ");
    }
}
