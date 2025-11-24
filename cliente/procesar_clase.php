<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea cliente
requerir_rol('cliente');

// Verificar que sea POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener datos del formulario
    $cliente_id = $_SESSION['usuario_id'];
    $instructor_id = mysqli_real_escape_string($conexion, $_POST['instructor_id']);
    $fecha = mysqli_real_escape_string($conexion, $_POST['fecha']);
    $hora_inicio = mysqli_real_escape_string($conexion, $_POST['hora_inicio']);
    $notas = mysqli_real_escape_string($conexion, $_POST['notas']);

    // Calcular hora de fin (1 hora después)
    $hora_inicio_obj = new DateTime($hora_inicio);
    $hora_fin_obj = clone $hora_inicio_obj;
    $hora_fin_obj->modify('+1 hour');
    $hora_fin = $hora_fin_obj->format('H:i:s');

    // Convertir hora_inicio a formato completo
    $hora_inicio_completa = $hora_inicio . ':00';

    // Validaciones
    $errores = array();

    // Verificar que la fecha sea futura
    $fecha_actual = date('Y-m-d');
    if ($fecha <= $fecha_actual) {
        $errores[] = "La fecha debe ser al menos un día en el futuro";
    }

    // Verificar que el instructor existe y está activo
    $sql_instructor = "SELECT id FROM usuarios WHERE id = '$instructor_id' AND rol = 'instructor' AND activo = 1";
    $resultado_instructor = mysqli_query($conexion, $sql_instructor);
    if (mysqli_num_rows($resultado_instructor) == 0) {
        $errores[] = "El instructor seleccionado no es válido";
    }

    // Verificar que el horario esté disponible
    $sql_disponibilidad = "SELECT id FROM clases 
                           WHERE instructor_id = '$instructor_id' 
                           AND fecha = '$fecha' 
                           AND hora_inicio = '$hora_inicio_completa'
                           AND estado != 'cancelada'";
    $resultado_disponibilidad = mysqli_query($conexion, $sql_disponibilidad);
    if (mysqli_num_rows($resultado_disponibilidad) > 0) {
        $errores[] = "Este horario ya no está disponible";
    }

    // Si no hay errores, crear la clase
    if (empty($errores)) {

        $sql = "INSERT INTO clases (cliente_id, instructor_id, fecha, hora_inicio, hora_fin, estado, notas) 
                VALUES ('$cliente_id', '$instructor_id', '$fecha', '$hora_inicio_completa', '$hora_fin', 'pendiente', '$notas')";

        if (mysqli_query($conexion, $sql)) {
            $_SESSION['mensaje'] = "¡Clase agendada exitosamente! Recibirás una confirmación pronto.";
            $_SESSION['tipo_mensaje'] = "success";
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['mensaje'] = "Error al agendar la clase: " . mysqli_error($conexion);
            $_SESSION['tipo_mensaje'] = "error";
            header("Location: agendar_clase.php");
            exit();
        }
    } else {
        // Mostrar errores
        $_SESSION['mensaje'] = implode("<br>", $errores);
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: agendar_clase.php");
        exit();
    }
} else {
    // Si no es POST, redirigir
    header("Location: agendar_clase.php");
    exit();
}

mysqli_close($conexion);
