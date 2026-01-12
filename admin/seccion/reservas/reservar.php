<?php
include("../../bd.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
    $cliente = isset($_POST['cliente']) ? trim($_POST['cliente']) : "";

    try {
        if ($cliente !== "") {
            $stmt = $conexion->prepare("UPDATE mesas SET estado = 0, cliente = ? WHERE id = ?");
            $stmt->execute([$cliente, $id]);
        } else {
            $stmt = $conexion->prepare("UPDATE mesas SET estado = 1, cliente = NULL WHERE id = ?");
            $stmt->execute([$id]);
        }
        echo json_encode(["success" => true]);
    } catch (Exception $e) {
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
    exit;
}

echo json_encode(["success" => false, "error" => "Petición inválida"]);
exit;
