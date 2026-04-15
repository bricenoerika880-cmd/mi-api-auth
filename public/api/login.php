<?php
// public/api/login.php
// Script para la autenticación de usuarios

// 1. Incluir la configuración de la base de datos
require_once 'config.php';

// 2. Leer el cuerpo de la petición
$data = json_decode(file_get_contents("php://input"));

// 3. Verificar que los datos no estén vacíos
if( !empty($data->usuario) && !empty($data->contrasena) ) {

    $usuario = htmlspecialchars(strip_tags($data->usuario));
    $contrasena_ingresada = htmlspecialchars(strip_tags($data->contrasena));

    // 4. Buscar al usuario en la base de datos por su nombre
    $query = "SELECT id, usuario, contrasena FROM usuarios WHERE usuario = :usuario LIMIT 1";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(":usuario", $usuario);
    $stmt->execute();

    // 5. Verificar si se encontró un usuario
    if($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $contrasena_hash_db = $row["contrasena"];

        // 6. Verificar la contraseña ingresada contra el hash guardado
        if(password_verify($contrasena_ingresada, $contrasena_hash_db)) {
            // Autenticación satisfactoria
            http_response_code(200);
            echo json_encode(["message" => "Autenticación satisfactoria.", "user_id" => $row["id"]]);
        } else {
            // Contraseña incorrecta
            http_response_code(401); // No autorizado
            echo json_encode(["message" => "Error en la autenticación. Credenciales inválidas."]);
        }
    } else {
        // Usuario no encontrado
        http_response_code(401);
        echo json_encode(["message" => "Error en la autenticación. Credenciales inválidas."]);
    }

} else {
    http_response_code(400);
    echo json_encode(["message" => "Solicitud incorrecta. Faltan usuario o contraseña."]);
}
?>