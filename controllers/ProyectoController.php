<?php
require_once __DIR__ . '/../models/Proyecto.php';

class ProyectoController {
    private $model;

    public function __construct() {
        $this->model = new Proyecto();
    }

    public function listar() {
        return $this->model->obtenerTodos();
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        try {
            $nombre_proyecto      = trim($_POST['nombre_proyecto']);
            $descripcion          = trim($_POST['descripcion']);
            $fecha_inicio         = $_POST['fecha_inicio'];
            $fecha_fin_estimada   = !empty($_POST['fecha_fin_estimada']) ? $_POST['fecha_fin_estimada'] : null;
            $estado               = $_POST['estado'];
            $id_cliente           = intval($_POST['id_cliente']);
            $id_personal_asignado = intval($_POST['id_personal_asignado']);

            if ($_POST['accion_proyecto'] === 'registrar') {
                $this->model->registrar($nombre_proyecto, $descripcion, $fecha_inicio, $fecha_fin_estimada, $estado, $id_cliente, $id_personal_asignado);
                header("Location: ../views/dashboard.php?modulo=proyectos&success=proyecto_registrado");
            } elseif ($_POST['accion_proyecto'] === 'actualizar') {
                $id_proyecto = intval($_POST['id_proyecto']);
                $this->model->actualizar($id_proyecto, $nombre_proyecto, $descripcion, $fecha_inicio, $fecha_fin_estimada, $estado, $id_cliente, $id_personal_asignado);
                header("Location: ../views/dashboard.php?modulo=proyectos&success=proyecto_actualizado");
            }
        } catch (PDOException $e) {
            header("Location: ../views/dashboard.php?modulo=proyectos&error=error_sistema");
        }
        exit();
    }

    public function eliminar() {
        if (isset($_GET['eliminar_proyecto'])) {
            try {
                $id_proyecto = intval($_GET['eliminar_proyecto']);
                $resultado   = $this->model->eliminar($id_proyecto);

                if ($resultado) {
                    header("Location: ../views/dashboard.php?modulo=proyectos&success=proyecto_eliminado");
                } else {
                    header("Location: ../views/dashboard.php?modulo=proyectos&error=eliminacion_fallida");
                }
            } catch (PDOException $e) {
                header("Location: ../views/dashboard.php?modulo=proyectos&error=error_sistema");
            }
            exit();
        }
    }
}

$controller = new ProyectoController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->guardar();
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['eliminar_proyecto'])) {
    $controller->eliminar();
}