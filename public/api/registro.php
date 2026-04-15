<?php
// public/api/registro.php
// Script para el registro de nuevos usuarios

// 1. Incluir la configuración de la base de datos
require_once 'config.php';

// 2. Leer el cuerpo de la petición (que viene en JSON)
$data = json_decode(file_get_contents("php://input"));

// 3. Verificar que los datos necesarios no estén vacíos
if( !empty($data->usuario) && !empty($data->contrasena) ) {

    // 4. Limpiar y asignar los datos
    $usuario = htmlspecialchars(strip_tags($data->usuario));
    $contrasena_plana = htmlspecialchars(strip_tags($data->contrasena));

    // 5. ¡IMPORTANTE! Hashear (encriptar) la contraseña antes de guardarla
    $contrasena_hash = password_hash($contrasena_plana, PASSWORD_DEFAULT);

    // 6. Preparar la consulta SQL para insertar el nuevo usuario
    $query = "INSERT INTO usuarios (usuario, contrasena) VALUES (:usuario, :contrasena)";
    $stmt = $conexion->prepare($query);

    // 7. Vincular los parámetros para prevenir inyección SQL
    $stmt->bindParam(":usuario", $usuario);
    $stmt->bindParam(":contrasena", $contrasena_hash);

    // 8. Ejecutar la consulta
    if($stmt->execute()) {
        // Éxito: Código HTTP 201 (Creado)
        http_response_code(201);
        echo json_encode(["message" => "Usuario creado exitosamente."]);
    } else {
        // Error del servidor al ejecutar la consulta
        http_response_code(503);
        echo json_encode(["message" => "No se pudo crear el usuario."]);
    }
} else {
    // Datos incompletos: Código HTTP 400 (Solicitud incorrecta)
    http_response_code(400);
    echo json_encode(["message" => "No se pudo crear el usuario. Los datos están incompletos."]);
}
?>