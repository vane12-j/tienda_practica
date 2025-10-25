<?php
// --- Conexión a la base de datos ---
function db() {
    $host = "127.0.0.1";
    $dbname = "tienda";
    $user = "root";
    $pass = ""; 

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Error en la conexión a la base de datos: " . $e->getMessage());
    }
}