<?php
// public/api/config.php
// Configuración para la respuesta en JSON y CORS (permite peticiones desde cualquier origen)
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Datos de conexión a tu base de datos (ajusta según tu configuración local)
$host = 'localhost';
$db_name = 'api_db';     // El nombre de tu base de datos
$username = 'root';      // Tu usuario de MySQL
$password = '';          // Tu contraseña de MySQL

try {
    // Crear una conexión PDO
    $conexion = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    // Configurar PDO para que lance excepciones en caso de error
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Si hay error de conexión, detener el script y mostrar el error en JSON
    echo json_encode(["error" => "Error de conexión: " . $e->getMessage()]);
    exit();
}
?>