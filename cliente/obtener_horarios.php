<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea cliente
if (!esta_logueado() || $_SESSION['usuario_rol'] != 'cliente') {
    echo json_encode([]);
    exit();
}

// Obtener parámetros
$instructor_id = mysqli_real_escape_string($conexion, $_GET['instructor_id']);
$fecha = mysqli_real_escape_string($conexion, $_GET['fecha']);

// Horarios de trabajo (de 9:00 a 18:00, cada hora)
$horarios_trabajo = array(
    '09:00',
    '10:00',
    '11:00',
    '12:00',
    '14:00',
    '15:00',
    '16:00',
    '17:00'
);

// Obtener clases ya agendadas para este instructor en esta fecha
$sql = "SELECT hora_inicio FROM clases 
        WHERE instructor_id = '$instructor_id' 
        AND fecha = '$fecha' 
        AND estado != 'cancelada'";
$resultado = mysqli_query($conexion, $sql);

$horas_ocupadas = array();
while ($row = mysqli_fetch_assoc($resultado)) {
    $horas_ocupadas[] = substr($row['hora_inicio'], 0, 5); // Formato HH:MM
}

// Filtrar horarios disponibles
$horarios_disponibles = array();
foreach ($horarios_trabajo as $hora) {
    if (!in_array($hora, $horas_ocupadas)) {
        // Calcular hora de fin (1 hora después)
        $hora_inicio = new DateTime($hora);
        $hora_fin = clone $hora_inicio;
        $hora_fin->modify('+1 hour');

        $horarios_disponibles[] = array(
            'hora' => $hora,
            'hora_fin' => $hora_fin->format('H:i')
        );
    }
}

// Devolver JSON
header('Content-Type: application/json');
echo json_encode($horarios_disponibles);

mysqli_close($conexion);
