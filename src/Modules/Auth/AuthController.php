<?php

require_once __DIR__ . '/AuthModel.php';
require_once __DIR__ . '/../../Core/Controller.php';

class AuthController extends Controller {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['username'];
            $password = $_POST['password'];

            $user = AuthModel::findByUsername($username);

            if (!$user || !password_verify($password, $user['password'])) {
                $error = "Usuario o contraseña incorrectos.";
                return $this->view('auth/login', compact('error'));
            }

            $_SESSION['user'] = $user;
            header("Location: index.php");
            exit;
        }

        $this->view('auth/login');
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?r=login");
        exit;
    }
}
