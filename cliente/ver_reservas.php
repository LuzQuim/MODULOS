<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea cliente
requerir_rol('cliente');

$cliente_id = $_SESSION['usuario_id'];

// Obtener clases del cliente
$sql = "SELECT c.*, u.nombre as instructor_nombre, u.email as instructor_email
        FROM clases c
        INNER JOIN usuarios u ON c.instructor_id = u.id
        WHERE c.cliente_id = '$cliente_id'
        ORDER BY c.fecha DESC, c.hora_inicio DESC";
$resultado = mysqli_query($conexion, $sql);

// Separar clases por estado
$clases_pendientes = array();
$clases_confirmadas = array();
$clases_completadas = array();
$clases_canceladas = array();

while ($clase = mysqli_fetch_assoc($resultado)) {
    switch ($clase['estado']) {
        case 'pendiente':
            $clases_pendientes[] = $clase;
            break;
        case 'confirmada':
            $clases_confirmadas[] = $clase;
            break;
        case 'completada':
            $clases_completadas[] = $clase;
            break;
        case 'cancelada':
            $clases_canceladas[] = $clase;
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Reservas - Santuario Equino</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-amber-100 min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <svg class="w-8 h-8 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Mis Reservas</h1>
                        <p class="text-sm text-gray-600">Gestiona tus clases agendadas</p>
                    </div>
                </div>

                <a href="dashboard.php" class="flex items-center space-x-2 text-gray-700 hover:text-amber-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="font-medium">Volver</span>
                </a>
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

        <!-- Estadísticas Rápidas -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Pendientes</p>
                        <p class="text-3xl font-bold text-yellow-600"><?php echo count($clases_pendientes); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Confirmadas</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo count($clases_confirmadas); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Completadas</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo count($clases_completadas); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Canceladas</p>
                        <p class="text-3xl font-bold text-red-600"><?php echo count($clases_canceladas); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clases Pendientes y Confirmadas -->
        <?php if (count($clases_pendientes) > 0 || count($clases_confirmadas) > 0): ?>
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <svg class="w-7 h-7 text-amber-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Próximas Clases
                </h2>

                <div class="space-y-4">
                    <!-- Clases Pendientes -->
                    <?php foreach ($clases_pendientes as $clase): ?>
                        <div class="border-2 border-yellow-200 bg-yellow-50 rounded-xl p-6 hover:shadow-lg transition-all">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-3">
                                        <span class="px-3 py-1 bg-yellow-200 text-yellow-800 rounded-full text-xs font-bold mr-3">
                                            PENDIENTE
                                        </span>
                                        <span class="text-sm text-gray-600">
                                            ID: #<?php echo $clase['id']; ?>
                                        </span>
                                    </div>

                                    <div class="grid md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Instructor:</p>
                                            <p class="font-semibold text-gray-800"><?php echo $clase['instructor_nombre']; ?></p>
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
                                        <div class="bg-white rounded-lg p-3 mt-3">
                                            <p class="text-sm text-gray-600 mb-1">Notas:</p>
                                            <p class="text-sm text-gray-800"><?php echo $clase['notas']; ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-4 md:mt-0 md:ml-6 flex flex-col space-y-2">
                                    <button
                                        onclick="confirmarCancelacion(<?php echo $clase['id']; ?>)"
                                        class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm font-medium">
                                        Cancelar Clase
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Clases Confirmadas -->
                    <?php foreach ($clases_confirmadas as $clase): ?>
                        <div class="border-2 border-green-200 bg-green-50 rounded-xl p-6 hover:shadow-lg transition-all">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center mb-3">
                                        <span class="px-3 py-1 bg-green-200 text-green-800 rounded-full text-xs font-bold mr-3">
                                            ✓ CONFIRMADA
                                        </span>
                                        <span class="text-sm text-gray-600">
                                            ID: #<?php echo $clase['id']; ?>
                                        </span>
                                    </div>

                                    <div class="grid md:grid-cols-3 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Instructor:</p>
                                            <p class="font-semibold text-gray-800"><?php echo $clase['instructor_nombre']; ?></p>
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
                                        <div class="bg-white rounded-lg p-3 mt-3">
                                            <p class="text-sm text-gray-600 mb-1">Notas:</p>
                                            <p class="text-sm text-gray-800"><?php echo $clase['notas']; ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-4 md:mt-0 md:ml-6 flex flex-col space-y-2">
                                    <button
                                        onclick="confirmarCancelacion(<?php echo $clase['id']; ?>)"
                                        class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm font-medium">
                                        Cancelar Clase
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Clases Completadas -->
        <?php if (count($clases_completadas) > 0): ?>
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <svg class="w-7 h-7 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                    Historial de Clases Completadas
                </h2>

                <div class="space-y-4">
                    <?php foreach ($clases_completadas as $clase): ?>
                        <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-all bg-gray-50">
                            <div class="flex items-center mb-3">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold mr-3">
                                    COMPLETADA
                                </span>
                                <span class="text-sm text-gray-600">
                                    ID: #<?php echo $clase['id']; ?>
                                </span>
                            </div>

                            <div class="grid md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Instructor:</p>
                                    <p class="font-semibold text-gray-800"><?php echo $clase['instructor_nombre']; ?></p>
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
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Clases Canceladas -->
        <?php if (count($clases_canceladas) > 0): ?>
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <svg class="w-7 h-7 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Clases Canceladas
                </h2>

                <div class="space-y-4">
                    <?php foreach ($clases_canceladas as $clase): ?>
                        <div class="border border-red-200 rounded-xl p-6 bg-red-50">
                            <div class="flex items-center mb-3">
                                <span class="px-3 py-1 bg-red-200 text-red-800 rounded-full text-xs font-bold mr-3">
                                    CANCELADA
                                </span>
                                <span class="text-sm text-gray-600">
                                    ID: #<?php echo $clase['id']; ?>
                                </span>
                            </div>

                            <div class="grid md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Instructor:</p>
                                    <p class="font-semibold text-gray-800"><?php echo $clase['instructor_nombre']; ?></p>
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
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Si no hay clases -->
        <?php if (count($clases_pendientes) == 0 && count($clases_confirmadas) == 0 && count($clases_completadas) == 0 && count($clases_canceladas) == 0): ?>
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">No tienes clases agendadas</h3>
                <p class="text-gray-600 mb-6">¡Agenda tu primera clase con uno de nuestros instructores!</p>
                <a href="agendar_clase.php" class="inline-block bg-gradient-to-r from-amber-500 to-orange-500 text-white px-8 py-3 rounded-xl font-semibold hover:from-amber-600 hover:to-orange-600 transition-all">
                    Agendar Clase Ahora
                </a>
            </div>
        <?php endif; ?>

    </main>

    <!-- Modal de Confirmación para Cancelar -->
    <div id="modal-cancelar" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">¿Cancelar Clase?</h3>
                <p class="text-gray-600">Esta acción no se puede deshacer. La clase será marcada como cancelada.</p>
            </div>

            <form id="form-cancelar" action="cancelar_clase.php" method="POST">
                <input type="hidden" id="clase-id-cancelar" name="clase_id">

                <div class="flex space-x-4">
                    <button
                        type="button"
                        onclick="cerrarModal()"
                        class="flex-1 bg-gray-300 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-400 transition-colors font-medium">
                        No, mantener
                    </button>
                    <button
                        type="submit"
                        class="flex-1 bg-red-500 text-white px-6 py-3 rounded-xl hover:bg-red-600 transition-colors font-medium">
                        Sí, cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function confirmarCancelacion(claseId) {
            document.getElementById('clase-id-cancelar').value = claseId;
            document.getElementById('modal-cancelar').classList.remove('hidden');
        }

        function cerrarModal() {
            document.getElementById('modal-cancelar').classList.add('hidden');
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('modal-cancelar').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });
    </script>

</body>

</html>
<?php
mysqli_close($conexion);
?>