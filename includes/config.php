<?php
// Configuración de encoding DEBE SER LO PRIMERO EN EL ARCHIVO
header('Content-Type: text/html; charset=UTF-8');
ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');

session_start();

// Conexión a la base de datos CON UTF-8
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "registro_ayuntamiento";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// ESTA LÍNEA ES CRUCIAL
if (!$conn->set_charset("utf8mb4")) {
    die("Error al configurar charset: " . $conn->error);
}

// Datos del ayuntamiento CON ACENTOS DIRECTOS
$ayuntamiento = [
    "nombre" => "Acuse - Mi Llave MX",
    "direccion" => "Direccion de Informatica, Av. Principal a lado de los cajeros BBVA",
    "telefono" => "Mas informacion 9971668384",
    "horario" => "Lunes a Viernes de 8:00 a 16:00 hrs"
];

// Función de sanitización CON UTF-8
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}
?>