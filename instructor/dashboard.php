<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea instructor
requerir_rol('instructor');

$instructor_id = $_SESSION['usuario_id'];

// Obtener fecha actual
$fecha_hoy = date('Y-m-d');

// Obtener clases del instructor
$sql = "SELECT c.*, u.nombre as cliente_nombre, u.email as cliente_email
        FROM clases c
        INNER JOIN usuarios u ON c.cliente_id = u.id
        WHERE c.instructor_id = '$instructor_id'
        ORDER BY c.fecha DESC, c.hora_inicio DESC";
$resultado = mysqli_query($conexion, $sql);

// Separar clases
$clases_hoy = array();
$clases_pendientes = array();
$clases_confirmadas = array();
$clases_completadas = array();

while ($clase = mysqli_fetch_assoc($resultado)) {
    // Clases de hoy (pendientes o confirmadas)
    if ($clase['fecha'] == $fecha_hoy && in_array($clase['estado'], ['pendiente', 'confirmada'])) {
        $clases_hoy[] = $clase;
    }

    // Separar por estado
    if ($clase['estado'] == 'pendiente' && $clase['fecha'] >= $fecha_hoy) {
        $clases_pendientes[] = $clase;
    } elseif ($clase['estado'] == 'confirmada' && $clase['fecha'] >= $fecha_hoy) {
        $clases_confirmadas[] = $clase;
    } elseif ($clase['estado'] == 'completada') {
        $clases_completadas[] = $clase;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Instructor - Santuario Equino</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body class="bg-gray-100">

    <!-- Header del Dashboard -->
    <header class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <svg class="w-8 h-8 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Panel Instructor</h1>
                        <p class="text-sm text-gray-600">Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?></p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="../index.php" class="text-gray-600 hover:text-amber-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </a>
                    <a href="../logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors">
                        Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="container mx-auto px-6 py-8">

        <!-- Mensajes -->
        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="mb-6 p-4 rounded-xl <?php echo $_SESSION['tipo_mensaje'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                <?php
                echo $_SESSION['mensaje'];
                unset($_SESSION['mensaje']);
                unset($_SESSION['tipo_mensaje']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Estadísticas -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <?php
            // Contar estadísticas
            $sql_stats = "SELECT 
                          SUM(CASE WHEN fecha = '$fecha_hoy' AND estado IN ('pendiente', 'confirmada') THEN 1 ELSE 0 END) as hoy,
                          SUM(CASE WHEN estado = 'pendiente' AND fecha >= '$fecha_hoy' THEN 1 ELSE 0 END) as pendientes,
                          SUM(CASE WHEN estado = 'confirmada' AND fecha >= '$fecha_hoy' THEN 1 ELSE 0 END) as confirmadas,
                          SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) as completadas
                          FROM clases WHERE instructor_id = '$instructor_id'";
            $resultado_stats = mysqli_query($conexion, $sql_stats);
            $stats = mysqli_fetch_assoc($resultado_stats);
            ?>

            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">Clases Hoy</p>
                        <p class="text-4xl font-bold"><?php echo $stats['hoy']; ?></p>
                    </div>
                    <div class="w-14 h-14 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-1">Pendientes</p>
                        <p class="text-4xl font-bold text-yellow-600"><?php echo $stats['pendientes']; ?></p>
                    </div>
                    <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-1">Confirmadas</p>
                        <p class="text-4xl font-bold text-green-600"><?php echo $stats['confirmadas']; ?></p>
                    </div>
                    <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-1">Completadas</p>
                        <p class="text-4xl font-bold text-blue-600"><?php echo $stats['completadas']; ?></p>
                    </div>
                    <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clases de Hoy -->
        <?php if (count($clases_hoy) > 0): ?>
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl shadow-xl p-8 mb-8 text-white">
                <h2 class="text-3xl font-bold mb-6 flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Clases de Hoy - <?php echo date('d/m/Y'); ?>
                </h2>

                <div class="grid md:grid-cols-2 gap-6">
                    <?php foreach ($clases_hoy as $clase): ?>
                        <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6 border border-white border-opacity-20">
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3 py-1 bg-white bg-opacity-20 rounded-full text-sm font-bold">
                                    <?php echo date('H:i', strtotime($clase['hora_inicio'])); ?> - <?php echo date('H:i', strtotime($clase['hora_fin'])); ?>
                                </span>
                                <span class="px-3 py-1 <?php echo $clase['estado'] == 'confirmada' ? 'bg-green-500' : 'bg-yellow-500'; ?> rounded-full text-white text-xs font-bold">
                                    <?php echo strtoupper($clase['estado']); ?>
                                </span>
                            </div>

                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <p class="font-semibold"><?php echo $clase['cliente_nombre']; ?></p>
                                </div>
                                <?php if (!empty($clase['notas'])): ?>
                                    <div class="bg-white bg-opacity-10 rounded-lg p-3 mt-3">
                                        <p class="text-sm"><strong>Notas:</strong> <?php echo $clase['notas']; ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Clases Pendientes de Confirmación -->
        <?php if (count($clases_pendientes) > 0): ?>
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <svg class="w-7 h-7 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Clases Pendientes de Confirmación
                </h2>

                <div class="space-y-4">
                    <?php foreach ($clases_pendientes as $clase): ?>
                        <div class="border-2 border-yellow-200 bg-yellow-50 rounded-xl p-6 hover:shadow-lg transition-all">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-3">
                                        <span class="px-3 py-1 bg-yellow-200 text-yellow-800 rounded-full text-xs font-bold mr-3">
                                            PENDIENTE
                                        </span>
                                        <span class="text-sm text-gray-600">ID: #<?php echo $clase['id']; ?></span>
                                    </div>

                                    <div class="grid md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Cliente:</p>
                                            <p class="font-semibold text-gray-800"><?php echo $clase['cliente_nombre']; ?></p>
                                            <p class="text-sm text-gray-500"><?php echo $clase['cliente_email']; ?></p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Fecha:</p>
                                            <p class="font-semibold text-gray-800"><?php echo date('d/m/Y', strtotime($clase['fecha'])); ?></p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Horario:</p>
                                            <p class="font-semibold text-gray-800">
                                                <?php echo date('H:i', strtotime($clase['hora_inicio'])); ?> -
                                                <?php echo date('H:i', strtotime($clase['hora_fin'])); ?>
                                            </p>
                                        </div>
                                    </div>

                                    <?php if (!empty($clase['notas'])): ?>
                                        <div class="bg-white rounded-lg p-3">
                                            <p class="text-sm text-gray-600 mb-1">Notas del cliente:</p>
                                            <p class="text-sm text-gray-800"><?php echo $clase['notas']; ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-4 md:mt-0 md:ml-6 flex flex-col space-y-2">
                                    <button
                                        onclick="confirmarClase(<?php echo $clase['id']; ?>)"
                                        class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors font-medium">
                                        ✓ Confirmar
                                    </button>
                                    <button
                                        onclick="rechazarClase(<?php echo $clase['id']; ?>)"
                                        class="px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors font-medium">
                                        ✗ Rechazar
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Clases Confirmadas (Próximas) -->
        <?php if (count($clases_confirmadas) > 0): ?>
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <svg class="w-7 h-7 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Próximas Clases Confirmadas
                </h2>

                <div class="space-y-4">
                    <?php foreach ($clases_confirmadas as $clase): ?>
                        <div class="border-2 border-green-200 bg-green-50 rounded-xl p-6">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-3">
                                        <span class="px-3 py-1 bg-green-200 text-green-800 rounded-full text-xs font-bold mr-3">
                                            ✓ CONFIRMADA
                                        </span>
                                        <span class="text-sm text-gray-600">ID: #<?php echo $clase['id']; ?></span>
                                    </div>

                                    <div class="grid md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Cliente:</p>
                                            <p class="font-semibold text-gray-800"><?php echo $clase['cliente_nombre']; ?></p>
                                            <p class="text-sm text-gray-500"><?php echo $clase['cliente_email']; ?></p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Fecha:</p>
                                            <p class="font-semibold text-gray-800"><?php echo date('d/m/Y', strtotime($clase['fecha'])); ?></p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Horario:</p>
                                            <p class="font-semibold text-gray-800">
                                                <?php echo date('H:i', strtotime($clase['hora_inicio'])); ?> -
                                                <?php echo date('H:i', strtotime($clase['hora_fin'])); ?>
                                            </p>
                                        </div>
                                    </div>

                                    <?php if (!empty($clase['notas'])): ?>
                                        <div class="bg-white rounded-lg p-3">
                                            <p class="text-sm text-gray-600 mb-1">Notas:</p>
                                            <p class="text-sm text-gray-800"><?php echo $clase['notas']; ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-4 md:mt-0 md:ml-6">
                                    <button
                                        onclick="marcarCompletada(<?php echo $clase['id']; ?>)"
                                        class="px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors font-medium">
                                        Marcar como Completada
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Historial de Clases Completadas -->
        <?php if (count($clases_completadas) > 0): ?>
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <svg class="w-7 h-7 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    Historial de Clases (Últimas 10)
                </h2>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Fecha</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Horario</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Cliente</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php
                            $count = 0;
                            foreach ($clases_completadas as $clase):
                                if ($count >= 10) break;
                                $count++;
                            ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-800"><?php echo date('d/m/Y', strtotime($clase['fecha'])); ?></td>
                                    <td class="px-4 py-3 text-sm text-gray-800">
                                        <?php echo date('H:i', strtotime($clase['hora_inicio'])); ?> -
                                        <?php echo date('H:i', strtotime($clase['hora_fin'])); ?>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-800"><?php echo $clase['cliente_nombre']; ?></td>
                                    <td class="px-4 py-3">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                            COMPLETADA
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Si no hay clases -->
        <?php if (count($clases_pendientes) == 0 && count($clases_confirmadas) == 0 && count($clases_completadas) == 0): ?>
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">No tienes clases programadas</h3>
                <p class="text-gray-600">Las nuevas solicitudes de clase aparecerán aquí</p>
            </div>
        <?php endif; ?>

    </main>

    <!-- JavaScript -->
    <script>
        function confirmarClase(claseId) {
            if (confirm('¿Confirmar esta clase?')) {
                window.location.href = 'gestionar_clase.php?accion=confirmar&id=' + claseId;
            }
        }

        function rechazarClase(claseId) {
            if (confirm('¿Estás seguro de rechazar esta clase? El cliente será notificado.')) {
                window.location.href = 'gestionar_clase.php?accion=rechazar&id=' + claseId;
            }
        }

        function marcarCompletada(claseId) {
            if (confirm('¿Marcar esta clase como completada?')) {
                window.location.href = 'gestionar_clase.php?accion=completar&id=' + claseId;
            }
        }
    </script>

</body>

</html>
<?php
mysqli_close($conexion);
?>