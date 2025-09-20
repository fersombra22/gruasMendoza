<?php
// Configuración de la base de datos
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "gruas";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener datos de la solicitud
$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? null;

if ($id) {
    // Actualizar el estado del camión
    $stmt = $conn->prepare("UPDATE camiones SET estado = 'ocupado' WHERE id = ?");
    if ($stmt === false) {
        die("Error en la preparación: " . $conn->error);
    }
    
    $stmt->bind_param("i", $id);

    // Ejecutar la declaración
    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $stmt->error]);
    }

    // Cerrar la declaración
    $stmt->close();
} else {
    echo json_encode(["success" => false, "error" => "ID no válido"]);
}

// Cerrar conexión
$conn->close();
?>