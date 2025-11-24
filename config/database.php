<?php
// Configuración de la base de datos

// Datos de conexión
$servidor = "localhost";
$usuario_db = "root";
$password_db = "";
$nombre_db = "santuario_equino";

// Crear conexión
$conexion = mysqli_connect($servidor, $usuario_db, $password_db, $nombre_db);

// Configurar charset para caracteres especiales
mysqli_set_charset($conexion, "utf8mb4");

// Verificar conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Esta variable se usará en todos los archivos que incluyan este
