<?php
header("Content-Type: application/json; charset=utf-8");
include("../conexion.php");

$sql = "SELECT id, nombre_original, tipo, ruta, fecha_subida FROM archivos ORDER BY fecha_subida DESC";
$resultado = $conn->query($sql);

$archivos = [];

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $archivos[] = $fila;
    }
}

echo json_encode([
    "status" => "success",
    "archivos" => $archivos
]);

$conn->close();
?>