<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea instructor
requerir_rol('instructor');

$instructor_id = $_SESSION['usuario_id'];

// Verificar parámetros GET
if (!isset($_GET['accion']) || !isset($_GET['id'])) {
    $_SESSION['mensaje'] = "Parámetros inválidos";
    $_SESSION['tipo_mensaje'] = "error";
    header("Location: dashboard.php");
    exit();
}

$accion = $_GET['accion'];
$clase_id = mysqli_real_escape_string($conexion, $_GET['id']);

// Verificar que la clase pertenezca al instructor
$sql_verificar = "SELECT id, estado, fecha FROM clases 
                  WHERE id = '$clase_id' AND instructor_id = '$instructor_id'";
$resultado_verificar = mysqli_query($conexion, $sql_verificar);

if (mysqli_num_rows($resultado_verificar) == 0) {
    $_SESSION['mensaje'] = "No tienes permiso para gestionar esta clase";
    $_SESSION['tipo_mensaje'] = "error";
    header("Location: dashboard.php");
    exit();
}

$clase = mysqli_fetch_assoc($resultado_verificar);

// Procesar según la acción
switch ($accion) {
    case 'confirmar':
        // Verificar que esté pendiente
        if ($clase['estado'] != 'pendiente') {
            $_SESSION['mensaje'] = "Esta clase ya no está pendiente";
            $_SESSION['tipo_mensaje'] = "error";
            header("Location: dashboard.php");
            exit();
        }

        // Confirmar la clase
        $sql = "UPDATE clases SET estado = 'confirmada' WHERE id = '$clase_id'";
        if (mysqli_query($conexion, $sql)) {
            $_SESSION['mensaje'] = "Clase confirmada exitosamente";
            $_SESSION['tipo_mensaje'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al confirmar la clase";
            $_SESSION['tipo_mensaje'] = "error";
        }
        break;

    case 'rechazar':
        // Verificar que esté pendiente
        if ($clase['estado'] != 'pendiente') {
            $_SESSION['mensaje'] = "Esta clase ya no está pendiente";
            $_SESSION['tipo_mensaje'] = "error";
            header("Location: dashboard.php");
            exit();
        }

        // Rechazar la clase (marcar como cancelada)
        $sql = "UPDATE clases SET estado = 'cancelada' WHERE id = '$clase_id'";
        if (mysqli_query($conexion, $sql)) {
            $_SESSION['mensaje'] = "Clase rechazada";
            $_SESSION['tipo_mensaje'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al rechazar la clase";
            $_SESSION['tipo_mensaje'] = "error";
        }
        break;

    case 'completar':
        // Verificar que esté confirmada
        if ($clase['estado'] != 'confirmada') {
            $_SESSION['mensaje'] = "Solo puedes completar clases confirmadas";
            $_SESSION['tipo_mensaje'] = "error";
            header("Location: dashboard.php");
            exit();
        }

        // Marcar como completada
        $sql = "UPDATE clases SET estado = 'completada' WHERE id = '$clase_id'";
        if (mysqli_query($conexion, $sql)) {
            $_SESSION['mensaje'] = "Clase marcada como completada";
            $_SESSION['tipo_mensaje'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al completar la clase";
            $_SESSION['tipo_mensaje'] = "error";
        }
        break;

    default:
        $_SESSION['mensaje'] = "Acción no válida";
        $_SESSION['tipo_mensaje'] = "error";
        break;
}

header("Location: dashboard.php");
exit();

mysqli_close($conexion);
