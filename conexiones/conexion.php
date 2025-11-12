<?php
// Parámetros de conexión
$host = "localhost";          // Servidor local
$usuario = "root";            // Usuario por defecto en XAMPP
$contrasena = "";             // Sin contraseña por defecto
$base_datos = "proyecto_taxi"; // Nombre de tu base de datos

// Crear conexión
$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
} else {
    
}
?>