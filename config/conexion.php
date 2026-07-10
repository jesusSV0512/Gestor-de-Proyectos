<?php
    $host = "localhost";
    $db = "tecnosoluciones";
    $user = "root";
    $pass = "1234";
    
    $conn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

    try {
        $pdo = new PDO($conn, $user, $pass);

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    catch (PDOException $e) {
        echo "Error de conexión: " . $e->getMessage();
        exit();
    }

?>