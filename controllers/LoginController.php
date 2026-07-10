<?php
require_once __DIR__ . "/../models/Usuario.php";

class LoginController {
    public function procesarLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo   = trim($_POST['correo']);
            $password = trim($_POST['password']);

            $usuarioModel = new Usuario();
            $usuario = $usuarioModel->buscarUsuario($correo);

            if ($usuario && password_verify($password, $usuario['password'])) {
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nombre']     = $usuario['nombre'];
                $_SESSION['apellidos']  = $usuario['apellidos'];
                $_SESSION['correo']     = $usuario['correo'];
                $_SESSION['rol']        = $usuario['rol'] ?? 'Invitado';

                header("Location: ../views/dashboard.php?modulo=inicio");
                exit();
            } else {
                header("Location: ../views/login.php?error=1");
                exit();
            }
        }

        if (isset($_GET['accion']) && $_GET['accion'] === 'logout') {
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            session_unset();
            session_destroy();
            header("Location: ../views/login.php");
            exit();
        }
    }
}

$login = new LoginController();
$login->procesarLogin();