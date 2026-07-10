<?php
require_once __DIR__ . "/../models/Cliente.php";

class ClienteController {
    private $model;

    public function __construct() {
        $this->model = new Cliente();
    }

    public function listar() {
        return $this->model->obtenerTodos();
    }

    public function guardar() {
        try {
            $dni          = trim($_POST['dni']);
            $razon_social = trim($_POST['razon_social']);
            $telefono     = trim($_POST['telefono']);
            $correo       = trim($_POST['correo']);
            $direccion    = trim($_POST['direccion']);

            if ($_POST["accion_cliente"] === "registrar") {
                $this->model->registrarCliente($dni, $razon_social, $telefono, $correo, $direccion);
                header("Location: ../views/dashboard.php?modulo=clientes&success=registrado");
            } elseif ($_POST['accion_cliente'] === "actualizar") {
                $id_cliente = trim($_POST['id_cliente']);
                $this->model->actualizarCliente($id_cliente, $dni, $razon_social, $telefono, $correo, $direccion);
                header("Location: ../views/dashboard.php?modulo=clientes&success=actualizado");
            }
        } catch (PDOException $e) {
            $error = ($e->getCode() == 23000) ? 'duplicado' : 'error_sistema';
            header("Location: ../views/dashboard.php?modulo=clientes&error=" . $error);
        }
        exit();
    }

    public function eliminar() {
        try {
            $id_cliente = intval($_GET['eliminar_cliente']);
            $resultado  = $this->model->eliminarCliente($id_cliente);

            if ($resultado) {
                header("Location: ../views/dashboard.php?modulo=clientes&success=cliente_eliminado");
            } else {
                header("Location: ../views/dashboard.php?modulo=clientes&error=eliminacion_fallida");
            }
        } catch (PDOException $e) {
            header("Location: ../views/dashboard.php?modulo=clientes&error=error_sistema");
        }
        exit();
    }
}

$controller = new ClienteController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->guardar();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['eliminar_cliente'])) {
    $controller->eliminar();
}