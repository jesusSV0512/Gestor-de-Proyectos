<?php
require_once __DIR__ . '/../config/conexion.php';

class Proyecto {
    private $db;

    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }


    public function obtenerTodos() {
        try {
            $sql = "SELECT p.id_proyecto, p.nombre_proyecto, p.descripcion, p.fecha_inicio, 
                           p.fecha_fin_estimada, p.estado, p.id_cliente, p.id_personal_asignado,
                           c.razon_social AS cliente_nombre,
                           CONCAT(u.nombre, ' ', u.apellidos) AS usuario_nombre
                    FROM proyectos p
                    INNER JOIN clientes c ON p.id_cliente = c.id_cliente
                    INNER JOIN usuarios u ON p.id_personal_asignado = u.id_usuario
                    ORDER BY p.id_proyecto ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error al obtener proyectos: " . $e->getMessage();
            return [];
        }
    }

    public function registrar($nombre_proyecto, $descripcion, $fecha_inicio, $fecha_fin_estimada, $estado, $id_cliente, $id_personal_asignado) {
            $sql = "INSERT INTO proyectos (nombre_proyecto, descripcion, fecha_inicio, fecha_fin_estimada, estado, id_cliente, id_personal_asignado) 
                    VALUES (:nombre_proyecto, :descripcion, :fecha_inicio, :fecha_fin_estimada, :estado, :id_cliente, :id_personal_asignado)";
            
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                ':nombre_proyecto'     => $nombre_proyecto,
                ':descripcion'         => $descripcion,
                ':fecha_inicio'        => $fecha_inicio,
                ':fecha_fin_estimada'  => $fecha_fin_estimada,
                ':estado'              => $estado, 
                ':id_cliente'          => $id_cliente,
                ':id_personal_asignado'=> $id_personal_asignado
            ]);
    }

    public function actualizar($id_proyecto, $nombre_proyecto, $descripcion, $fecha_inicio, $fecha_fin_estimada, $estado, $id_cliente, $id_personal_asignado) {
        try {
            $sql = "UPDATE proyectos 
                    SET nombre_proyecto = :nombre_proyecto, 
                        descripcion = :descripcion, 
                        fecha_inicio = :fecha_inicio, 
                        fecha_fin_estimada = :fecha_fin_estimada, 
                        estado = :estado, 
                        id_cliente = :id_cliente, 
                        id_personal_asignado = :id_personal_asignado 
                    WHERE id_proyecto = :id_proyecto";
            
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                ':id_proyecto'         => $id_proyecto,
                ':nombre_proyecto'     => $nombre_proyecto,
                ':descripcion'         => $descripcion,
                ':fecha_inicio'        => $fecha_inicio,
                ':fecha_fin_estimada'  => $fecha_fin_estimada,
                ':estado'              => $estado,
                ':id_cliente'          => $id_cliente,
                ':id_personal_asignado'=> $id_personal_asignado
            ]);
        } catch (PDOException $e) {
            echo "Error al actualizar proyecto: " . $e->getMessage();
            return false;
        }
    }

    public function eliminar($id_proyecto) {
        try {
            $sql = "DELETE FROM proyectos WHERE id_proyecto = :id_proyecto";
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([':id_proyecto' => $id_proyecto]);
        } catch (PDOException $e) {
            echo "Error al eliminar proyecto: " . $e->getMessage();
            return false;
        }
    }
}
?>