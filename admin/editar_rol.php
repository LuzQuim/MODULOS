<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea administrador
requerir_rol('administrador');

// Verificar que sea POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener datos del formulario
    $usuario_id = mysqli_real_escape_string($conexion, $_POST['usuario_id']);
    $nuevo_rol = mysqli_real_escape_string($conexion, $_POST['nuevo_rol']);

    // Validar que el rol sea válido
    $roles_validos = array('cliente', 'instructor', 'administrador');

    if (!in_array($nuevo_rol, $roles_validos)) {
        $_SESSION['mensaje'] = "Rol no válido";
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: dashboard.php");
        exit();
    }

    // No permitir que el administrador se quite sus propios permisos
    if ($usuario_id == $_SESSION['usuario_id'] && $nuevo_rol != 'administrador') {
        $_SESSION['mensaje'] = "No puedes cambiar tu propio rol de administrador";
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: dashboard.php");
        exit();
    }

    // Actualizar el rol en la base de datos
    $sql = "UPDATE usuarios SET rol = '$nuevo_rol' WHERE id = '$usuario_id'";

    if (mysqli_query($conexion, $sql)) {
        $_SESSION['mensaje'] = "Rol actualizado correctamente";
        $_SESSION['tipo_mensaje'] = "success";
    } else {
        $_SESSION['mensaje'] = "Error al actualizar el rol: " . mysqli_error($conexion);
        $_SESSION['tipo_mensaje'] = "error";
    }

    header("Location: dashboard.php");
    exit();
} else {
    // Si no es POST, redirigir
    header("Location: dashboard.php");
    exit();
}

mysqli_close($conexion);
