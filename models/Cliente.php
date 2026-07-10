<?php 

    require_once __DIR__ . "/../config/conexion.php";

    class Cliente {
        private $db;

        public function __construct() {

        global $pdo;
        $this->db = $pdo;
        }

        public function obtenerTodos () {
            try {
                $sql = "SELECT id_cliente, razon_social, dni, telefono, correo, direccion, fecha_creacion, fecha_modificacion  FROM CLIENTES ORDER BY id_cliente ASC";
                $stmt = $this->db->prepare($sql);
                $stmt->execute();

                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                echo "Error al obtener los clientes: " . $e->getMessage();
                return [];
            }
        }

        public function registrarCliente($dni, $razon_social, $telefono, $correo, $direccion) {
            $sql = "INSERT INTO clientes (dni, razon_social, telefono, correo, direccion) 
                    VALUES (:dni, :razon_social, :telefono, :correo, :direccion)";
            
            $stmt = $this->db->prepare($sql);
            
            return $stmt->execute([
                ':dni' => $dni,
                ':razon_social' => $razon_social,
                ':telefono' => $telefono,
                ':correo' => $correo,
                ':direccion' => $direccion
            ]);
        }

        public function eliminarCliente($id_cliente) {
            try {
                $sql = "DELETE FROM clientes WHERE id_cliente = :id_cliente";

                $stmt = $this->db->prepare($sql);
                return $stmt->execute([':id_cliente' => $id_cliente]);

            } catch (PDOException $e) {
                
                if ($e->getCode() == '23000') {
                    echo "No se puede eliminar el cliente porque tiene registros relacionados.";
                }
                return "Error al eliminar el cliente: " . $e->getMessage();
            }
        }

        public function actualizarCliente($id_cliente, $dni, $razon_social, $telefono, $correo, $direccion) {
            try {
                $sql = "UPDATE clientes SET dni = :dni, razon_social = :razon_social, telefono = :telefono, correo = :correo, direccion = :direccion WHERE id_cliente = :id_cliente";
                
                $stmt = $this->db->prepare($sql);

                return $stmt->execute([
                    ':id_cliente' => $id_cliente,
                    ':dni' => $dni,
                    ':razon_social' => $razon_social,
                    ':telefono' => $telefono,
                    ':correo' => $correo,
                    ':direccion' => $direccion
                ]);
            } catch (PDOException $e) {
                echo "Error al actualizar el cliente: " . $e->getMessage();
                return false;
            }
        }
    }

?>