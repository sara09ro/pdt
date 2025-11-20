<?php
session_start();
include("db/conexion.php");

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION['usuario'])) {
    echo json_encode(["status" => "error", "msg" => "Debes iniciar sesión"]);
    exit;
}

$id_usuario = $_SESSION['usuario']['id'] ?? null;

if (!$id_usuario) {
    echo json_encode(["status" => "error", "msg" => "Usuario inválido"]);
    exit;
}

$uploadDir = __DIR__ . "/uploads/";
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (isset($_FILES["archivo"])) {
    $fileName = basename($_FILES["archivo"]["name"]);
    $fileType = $_FILES["archivo"]["type"];
    $tmpName  = $_FILES["archivo"]["tmp_name"];

    $allowed = ["pdf","jpg","jpeg","png","gif"];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        echo json_encode(["status" => "error", "msg" => "Tipo de archivo no permitido"]);
        exit;
    }

    $newName = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "_", $fileName);
    $targetFile = $uploadDir . $newName;

    if (move_uploaded_file($tmpName, $targetFile)) {
        $sql = "INSERT INTO archivos (nombre_original, tipo, ruta, subido_por) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sssi", $fileName, $fileType, $newName, $id_usuario);
            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "msg" => "Archivo subido correctamente"]);
            } else {
                echo json_encode(["status" => "error", "msg" => "Error al guardar en la base de datos: " . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(["status" => "error", "msg" => "Error al preparar la consulta: " . $conn->error]);
        }
    } else {
        echo json_encode(["status" => "error", "msg" => "Error al mover el archivo"]);
    }
} else {
    echo json_encode(["status" => "error", "msg" => "No se recibió archivo"]);
}
?>