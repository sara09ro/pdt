<?php
include("db/conexion.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de archivo no válido");
}

$id = intval($_GET['id']);

$sql = "SELECT nombre_original, tipo, ruta FROM archivos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $archivo = $resultado->fetch_assoc();
    $rutaCompleta = __DIR__ . "/uploads/" . $archivo['ruta'];
    
    if (file_exists($rutaCompleta)) {
        header('Content-Description: File Transfer');
        header('Content-Type: ' . $archivo['tipo']);
        header('Content-Disposition: attachment; filename="' . basename($archivo['nombre_original']) . '"');
        header('Content-Length: ' . filesize($rutaCompleta));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        
        ob_clean();
        flush();
        readfile($rutaCompleta);
        exit;
    } else {
        die("El archivo no existe en el servidor");
    }
} else {
    die("Archivo no encontrado en la base de datos");
}

$stmt->close();
$conn->close();
?>