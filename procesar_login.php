<?php
// Iniciar sesión
session_start();

// Incluir archivo de conexión
include 'config/database.php';

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener datos del formulario
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];
    $recordar = isset($_POST['recordar']) ? true : false;

    // Variable para errores
    $errores = array();

    // Validar que los campos no estén vacíos
    if (empty($email)) {
        $errores[] = "El email es obligatorio";
    }

    if (empty($password)) {
        $errores[] = "La contraseña es obligatoria";
    }

    // Si no hay errores, proceder con la validación
    if (empty($errores)) {

        // Buscar usuario en la base de datos
        $sql = "SELECT * FROM usuarios WHERE email = '$email' AND activo = 1";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) == 1) {
            // Usuario encontrado
            $usuario = mysqli_fetch_assoc($resultado);

            // Verificar contraseña
            if (password_verify($password, $usuario['password'])) {
                // Contraseña correcta, crear sesión
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario_rol'] = $usuario['rol'];
                $_SESSION['logueado'] = true;

                // Si marcó recordar, crear cookie
                if ($recordar) {
                    setcookie('usuario_email', $email, time() + (86400 * 30), "/"); // 30 días
                }

                // Redirigir según el rol
                if ($usuario['rol'] == 'administrador') {
                    header("Location: admin/dashboard.php");
                } else if ($usuario['rol'] == 'instructor') {
                    header("Location: instructor/dashboard.php");
                } else {
                    header("Location: cliente/dashboard.php");
                }
                exit();
            } else {
                // Contraseña incorrecta
                $_SESSION['mensaje'] = "Contraseña incorrecta";
                $_SESSION['tipo_mensaje'] = "error";
                header("Location: login.php");
                exit();
            }
        } else {
            // Usuario no encontrado
            $_SESSION['mensaje'] = "No existe una cuenta con este email";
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
