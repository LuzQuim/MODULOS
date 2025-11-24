<?php
// Iniciar sesión
session_start();

// Incluir archivo de conexión
include 'config/database.php';

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener datos del formulario
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];

    // Variable para errores
    $errores = array();

    // Validar que los campos no estén vacíos
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    }

    if (empty($email)) {
        $errores[] = "El email es obligatorio";
    }

    if (empty($password)) {
        $errores[] = "La contraseña es obligatoria";
    }

    // Validar que las contraseñas coincidan
    if ($password != $confirmar_password) {
        $errores[] = "Las contraseñas no coinciden";
    }

    // Validar longitud de contraseña
    if (strlen($password) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres";
    }

    // Validar formato de email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El formato del email no es válido";
    }

    // Verificar si el email ya existe
    $consulta_email = "SELECT id FROM usuarios WHERE email = '$email'";
    $resultado_email = mysqli_query($conexion, $consulta_email);

    if (mysqli_num_rows($resultado_email) > 0) {
        $errores[] = "Este email ya está registrado";
    }

    // Si no hay errores, proceder con el registro
    if (empty($errores)) {

        // Encriptar la contraseña
        $password_encriptada = password_hash($password, PASSWORD_DEFAULT);

        // Por defecto, todos los nuevos usuarios son clientes
        $rol = 'cliente';

        // Insertar en la base de datos
        $sql = "INSERT INTO usuarios (nombre, email, password, rol) 
                VALUES ('$nombre', '$email', '$password_encriptada', '$rol')";

        if (mysqli_query($conexion, $sql)) {
            // Registro exitoso
            $_SESSION['mensaje'] = "Registro exitoso. Ya puedes iniciar sesión";
            $_SESSION['tipo_mensaje'] = "success";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['mensaje'] = "Error al registrar: " . mysqli_error($conexion);
            $_SESSION['tipo_mensaje'] = "error";
            header("Location: login.php");
            exit();
        }
    } else {
        // Hay errores, mostrarlos
        $_SESSION['mensaje'] = implode("<br>", $errores);
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: login.php");
        exit();
    }
} else {
    // Si no es POST, redirigir al login
    header("Location: login.php");
    exit();
}

// Cerrar conexión
mysqli_close($conexion);
