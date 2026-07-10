<?php
    require_once __DIR__ . "/../config/conexion.php";

    class Usuario {
        private $db;
        
        public function __construct() {
            global $pdo; 
            $this->db = $pdo;
        }

        public function obtenerTodos (){
            try {
                $sql = "SELECT id_usuario, nombre, apellidos, correo, rol FROM usuarios ORDER BY id_usuario ASC";
                $stmt = $this->db->query($sql); 
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                echo "Error al obtener los usuarios: " . $e->getMessage();
                return [];
            }
        }

        public function buscarUsuario($correo){
            try {
                $sql = "SELECT id_usuario, nombre, apellidos, correo, password, rol FROM usuarios WHERE correo = :correo";
                
                $stmt = $this->db->prepare($sql);
                $stmt->execute(['correo' => $correo]);
                return $stmt->fetch();
            } catch (PDOException $e) {
                echo "Error al buscar usuario: " . $e->getMessage();
                return false;
            }
        }


        public function registrar($nombre, $apellidos, $correo, $password_plano, $rol) {
            try {
                $password_cifrado = password_hash($password_plano, PASSWORD_DEFAULT);
                $sql = "INSERT INTO usuarios (nombre, apellidos, correo, password, rol) 
                    VALUES (:nombre, :apellidos, :correo, :password, :rol)";
                
                $stmt = $this->db->prepare($sql);

                $ok = $stmt->execute([
                    ':nombre'    => $nombre,
                    ':apellidos' => $apellidos,
                    ':correo'    => $correo,
                    ':password'  => $password_cifrado,
                    ':rol'       => $rol
                ]);

                return $ok ? true : false;

            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    return 'duplicado';
                }
                return false;
            }
        }

        public function eliminar($id_usuario) {
            try {

                $sqlUsuario = "DELETE FROM usuarios WHERE id_usuario = :id_usuario";
                $stmtUsuario = $this->db->prepare($sqlUsuario);
                $stmtUsuario->execute([':id_usuario' => $id_usuario]);
                
                $filasAfectadas = $stmtUsuario->rowCount();
                
                return $filasAfectadas > 0;

            } catch (PDOException $e) {
                error_log("Error al eliminar usuario: " . $e->getMessage());
                return false;
            }
        }

        public function buscarPorId($id_usuario) {
            try {
                $sql  = "SELECT id_usuario, nombre, apellidos, correo, rol FROM usuarios WHERE id_usuario = :id_usuario";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':id_usuario' => $id_usuario]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function actualizarPassword($id_usuario, $password_plano) {
            try {
                $sql  = "UPDATE usuarios SET password = :password WHERE id_usuario = :id_usuario";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([
                    ':password'   => password_hash($password_plano, PASSWORD_DEFAULT),
                    ':id_usuario' => $id_usuario
                ]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function actualizarPerfil($id_usuario, $nombre, $apellidos, $correo, $password_plano = '') {
            try {
                if (!empty($password_plano)) {
                    $sql = "UPDATE usuarios SET nombre = :nombre, apellidos = :apellidos, correo = :correo, password = :password WHERE id_usuario = :id_usuario";
                    $params = [
                        ':id_usuario' => $id_usuario,
                        ':nombre'     => $nombre,
                        ':apellidos'  => $apellidos,
                        ':correo'     => $correo,
                        ':password'   => password_hash($password_plano, PASSWORD_DEFAULT),
                    ];
                } else {
                    $sql = "UPDATE usuarios SET nombre = :nombre, apellidos = :apellidos, correo = :correo WHERE id_usuario = :id_usuario";
                    $params = [
                        ':id_usuario' => $id_usuario,
                        ':nombre'     => $nombre,
                        ':apellidos'  => $apellidos,
                        ':correo'     => $correo,
                    ];
                }
                $stmt = $this->db->prepare($sql);
                return $stmt->execute($params);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function actualizar($id_usuario, $nombre, $apellidos, $correo, $rol) {
            try {
                $sql = "UPDATE usuarios SET nombre = :nombre, apellidos = :apellidos, correo = :correo, rol = :rol WHERE id_usuario = :id_usuario";
                $stmt = $this->db->prepare($sql);
                return $stmt->execute([
                    ':id_usuario' => $id_usuario,
                    ':nombre' => $nombre,
                    ':apellidos' => $apellidos,
                    ':correo' => $correo,
                    ':rol' => $rol
                ]);
            } catch (PDOException $e) {
                echo "Error al actualizar usuario: " . $e->getMessage();
                return false;
            }
        }
    }
?>