<?php
require_once __DIR__ . '/../models/User.php';
class AuthController extends Controller
{
    public function __construct()
    {
        // pastikan session aktif
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $userModel = new User();

            $user = $userModel->login(
                $_POST['username'],
                $_POST['password']
            );

            if ($user) {
                $_SESSION['user'] = [
                    'id_user'  => $user['id_user'],
                    'username' => $user['username'],
                    'nama'     => $user['nama']
                ];

                header('Location: ' . $this->base_url('dashboard'));
                exit;
            }

            $_SESSION['error'] = 'Username atau password salah';
            header('Location: ' . $this->base_url('auth/login'));
            exit;
        }

        // view login TANPA app.php
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $userModel = new User();

            $data = [
                'username' => $_POST['username'],
                'nama'     => $_POST['nama'],
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
            ];

            if ($userModel->register($data)) {
                $_SESSION['success'] = 'Registrasi berhasil, silakan login';
                header('Location: ' . $this->base_url('auth/login'));
                exit;
            }

            $_SESSION['error'] = 'Registrasi gagal';
        }

        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();

        header('Location: ' . $this->base_url('auth/login'));
        exit;
    }
}
