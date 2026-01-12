<?php
$servidor = "localhost";
$baseDatos = "restaurante";
$usuario = "root";
$contrasena = ""; 

try {
    $conexion = new PDO("mysql:host=$servidor;dbname=$baseDatos;charset=utf8", $usuario, $contrasena);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $ex) {
    echo "Error de conexión: " . $ex->getMessage();
}
?>
