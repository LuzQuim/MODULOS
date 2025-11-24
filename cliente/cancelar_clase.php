<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea cliente
requerir_rol('cliente');

// Verificar que sea POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cliente_id = $_SESSION['usuario_id'];
    $clase_id = mysqli_real_escape_string($conexion, $_POST['clase_id']);

    // Verificar que la clase pertenezca al cliente
    $sql_verificar = "SELECT id, fecha, hora_inicio, estado FROM clases 
                      WHERE id = '$clase_id' AND cliente_id = '$cliente_id'";
    $resultado_verificar = mysqli_query($conexion, $sql_verificar);

    if (mysqli_num_rows($resultado_verificar) == 0) {
        $_SESSION['mensaje'] = "No tienes permiso para cancelar esta clase";
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: ver_reservas.php");
        exit();
    }

    $clase = mysqli_fetch_assoc($resultado_verificar);

    // Verificar que la clase no esté ya cancelada o completada
    if ($clase['estado'] == 'cancelada') {
        $_SESSION['mensaje'] = "Esta clase ya está cancelada";
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: ver_reservas.php");
        exit();
    }

    if ($clase['estado'] == 'completada') {
        $_SESSION['mensaje'] = "No puedes cancelar una clase que ya fue completada";
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: ver_reservas.php");
        exit();
    }

    // Verificar que falten al menos 12 horas para la clase
    $fecha_hora_clase = $clase['fecha'] . ' ' . $clase['hora_inicio'];
    $timestamp_clase = strtotime($fecha_hora_clase);
    $timestamp_actual = time();
    $horas_diferencia = ($timestamp_clase - $timestamp_actual) / 3600;

    if ($horas_diferencia < 12) {
        $_SESSION['mensaje'] = "No puedes cancelar una clase con menos de 12 horas de anticipación";
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: ver_reservas.php");
        exit();
    }

    // Cancelar la clase
    $sql_cancelar = "UPDATE clases SET estado = 'cancelada' WHERE id = '$clase_id'";

    if (mysqli_query($conexion, $sql_cancelar)) {
        $_SESSION['mensaje'] = "Clase cancelada exitosamente";
        $_SESSION['tipo_mensaje'] = "success";
    } else {
        $_SESSION['mensaje'] = "Error al cancelar la clase: " . mysqli_error($conexion);
        $_SESSION['tipo_mensaje'] = "error";
    }

    header("Location: ver_reservas.php");
    exit();
} else {
    header("Location: ver_reservas.php");
    exit();
}

mysqli_close($conexion);
