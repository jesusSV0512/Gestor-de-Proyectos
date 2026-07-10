<?php
require_once __DIR__ . "/../models/Usuario.php";

class UsuarioController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Usuario();
    }

    public function listar() {
        return $this->modelo->obtenerTodos();
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'registrar') {
            $nombre    = trim($_POST['nombre']);
            $apellidos = trim($_POST['apellidos']);
            $correo    = trim($_POST['correo']);
            $password  = trim($_POST['password']);
            $rol       = trim($_POST['rol']);
            $origen    = $_POST['origen'] ?? 'login'; // 'login' o 'dashboard'

            if (!empty($nombre) && !empty($apellidos) && !empty($correo) && !empty($password) && !empty($rol)) {
                $resultado = $this->modelo->registrar($nombre, $apellidos, $correo, $password, $rol);

                if ($origen === 'dashboard') {
                    // Viene del dashboard → quedarse en el dashboard con toast
                    if ($resultado === true) {
                        header("Location: ../views/dashboard.php?modulo=usuarios&success=usuario_creado");
                    } elseif ($resultado === 'duplicado') {
                        header("Location: ../views/dashboard.php?modulo=usuarios&error=correo_duplicado");
                    } else {
                        header("Location: ../views/dashboard.php?modulo=usuarios&error=registro_fallido");
                    }
                } else {
                    // Viene del login → volver al login con mensaje
                    if ($resultado === true) {
                        header("Location: ../views/login.php?success=registrado");
                    } elseif ($resultado === 'duplicado') {
                        header("Location: ../views/login.php?error=correo_duplicado");
                    } else {
                        header("Location: ../views/login.php?error=registro_fallido");
                    }
                }
                exit();
            } else {
                $destino = ($origen === 'dashboard')
                    ? "../views/dashboard.php?modulo=usuarios&error=campos_vacios"
                    : "../views/login.php?error=campos_vacios";
                header("Location: $destino");
                exit();
            }
        }
    }
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'actualizar') {
            if (session_status() == PHP_SESSION_NONE) session_start();

            $id_usuario = intval($_POST['id_usuario']);
            $nombre     = trim($_POST['nombre']);
            $apellidos  = trim($_POST['apellidos']);
            $rol        = trim($_POST['rol']);

            // Obtener correo actual desde BD (el campo es readonly, no viene por POST)
            $usuarioActual = $this->modelo->buscarPorId($id_usuario);
            if (!$usuarioActual) {
                header("Location: ../views/dashboard.php?modulo=usuarios&error=fallo_en_bd");
                exit();
            }
            $correo = $usuarioActual['correo'];

            if (!empty($id_usuario) && !empty($nombre) && !empty($apellidos) && !empty($rol)) {
                $resultado = $this->modelo->actualizar($id_usuario, $nombre, $apellidos, $correo, $rol);

                // La contraseña NUNCA se cambia desde aquí — solo el propio usuario puede cambiarla desde Mi Perfil

                if ($resultado) {
                    header("Location: ../views/dashboard.php?modulo=usuarios&success=usuario_actualizado");
                } else {
                    header("Location: ../views/dashboard.php?modulo=usuarios&error=actualizacion_fallida");
                }
                exit();
            }
        }
    }

    public function perfil() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'perfil') {
            if (session_status() == PHP_SESSION_NONE) session_start();

            $id_usuario = intval($_SESSION['id_usuario']);
            $nombre     = trim($_POST['nombre']);
            $apellidos  = trim($_POST['apellidos']);
            $correo     = $_SESSION['correo'] ?? ''; // correo no editable, siempre de la sesión
            $password   = trim($_POST['password'] ?? '');

            if (!empty($nombre) && !empty($apellidos)) {
                $resultado = $this->modelo->actualizarPerfil($id_usuario, $nombre, $apellidos, $correo, $password);

                if ($resultado) {
                    $_SESSION['nombre']    = $nombre;
                    $_SESSION['apellidos'] = $apellidos;
                    header("Location: ../views/dashboard.php?modulo=inicio&success=usuario_actualizado");
                } else {
                    header("Location: ../views/dashboard.php?modulo=inicio&error=actualizacion_fallida");
                }
                exit();
            }
        }
    }

    public function eliminar() {
        if (isset($_GET['eliminar_usuario'])) {
            $id_usuario = intval($_GET['eliminar_usuario']);
            $resultado = $this->modelo->eliminar($id_usuario);

            if ($resultado) {
                header("Location: ../views/dashboard.php?modulo=usuarios&success=usuario_eliminado");
            } else {
                header("Location: ../views/dashboard.php?modulo=usuarios&error=fallo_en_bd");
            }
            exit();
        }
    }
} 


$controller = new UsuarioController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    switch ($_POST['accion']) {
        case 'registrar':
            $controller->registrar();
            break;
        case 'actualizar':
            $controller->actualizar();
            break;
        case 'perfil':
            $controller->perfil();
            break;
    }
}

// Manejo de acciones GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['eliminar_usuario'])) {
    $controller->eliminar();
}
?>