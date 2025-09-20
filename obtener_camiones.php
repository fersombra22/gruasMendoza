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

// Consulta para obtener los camiones
$sql = "SELECT id, logo, estado, tiempo_ocupacion FROM camiones";
$result = $conn->query($sql);

$camiones = [];

if ($result->num_rows > 0) {
    // Almacenar cada camión en el array
    while ($row = $result->fetch_assoc()) {
        $camiones[] = $row;
    }
}

// Devolver la respuesta como JSON
header('Content-Type: application/json');
echo json_encode($camiones);

// Cerrar conexión
$conn->close();
?>