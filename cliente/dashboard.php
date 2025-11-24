<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea cliente
requerir_rol('cliente');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Cliente - Santuario Equino</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-amber-100 min-h-screen">

    <!-- Header del Dashboard -->
    <header class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <svg class="w-8 h-8 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Panel Cliente</h1>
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
    <main class="container mx-auto px-6 py-12">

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

        <!-- Título de Bienvenida -->
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                ¡Bienvenido al Santuario! 🐴
            </h2>
            <p class="text-xl text-gray-600">
                ¿Qué te gustaría hacer hoy?
            </p>
        </div>

        <!-- Cards de Opciones -->
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">

            <!-- Card 1: Crear Reserva -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 cursor-pointer group">
                <div class="h-48 bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity"></div>
                    <svg class="w-24 h-24 text-white transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-amber-600 transition-colors">
                        Crear Reserva
                    </h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Reserva tus visitas al santuario, tours guiados y actividades especiales con nuestros caballos.
                    </p>
                    <button
                        onclick="alert('Funcionalidad próximamente disponible')"
                        class="w-full bg-gradient-to-r from-amber-500 to-orange-500 text-white py-3 rounded-xl font-semibold hover:from-amber-600 hover:to-orange-600 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Hacer Reserva
                    </button>
                </div>
            </div>

            <!-- Card 2: Agendar Clase -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 cursor-pointer group">
                <div class="h-48 bg-gradient-to-br from-blue-400 to-cyan-500 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity"></div>
                    <svg class="w-24 h-24 text-white transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-blue-600 transition-colors">
                        Agendar Clase
                    </h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Programa tus clases de equitación con nuestros instructores profesionales certificados.
                    </p>
                    <a
                        href="agendar_clase.php"
                        class="block w-full bg-gradient-to-r from-blue-500 to-cyan-500 text-white py-3 rounded-xl font-semibold hover:from-blue-600 hover:to-cyan-600 transition-all duration-300 shadow-lg hover:shadow-xl text-center">
                        Agendar Ahora
                    </a>
                </div>
            </div>

            <!-- Card 3: Ver Reservas -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 cursor-pointer group">
                <div class="h-48 bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity"></div>
                    <svg class="w-24 h-24 text-white transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-green-600 transition-colors">
                        Ver Reservas
                    </h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Consulta todas tus reservas activas, historial de clases y próximas actividades programadas.
                    </p>
                    <a
                        href="ver_reservas.php"
                        class="block w-full bg-gradient-to-r from-green-500 to-emerald-500 text-white py-3 rounded-xl font-semibold hover:from-green-600 hover:to-emerald-600 transition-all duration-300 shadow-lg hover:shadow-xl text-center">
                        Ver Mis Reservas
                    </a>
                </div>
            </div>

        </div>

        <!-- Sección Informativa -->
        <div class="mt-16 max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Información Importante</h3>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-start">
                                <span class="text-amber-600 mr-2">•</span>
                                <span>Las reservas deben realizarse con al menos 24 horas de anticipación.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-amber-600 mr-2">•</span>
                                <span>Las clases de equitación incluyen todo el equipo necesario.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-amber-600 mr-2">•</span>
                                <span>Puedes cancelar o modificar tus reservas hasta 12 horas antes.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-amber-600 mr-2">•</span>
                                <span>Para más información, contáctanos al +34 123 456 789</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección de Estadísticas del Usuario -->
        <div class="mt-12 grid md:grid-cols-3 gap-6 max-w-4xl mx-auto">
            <?php
            // Obtener estadísticas del cliente
            $cliente_id = $_SESSION['usuario_id'];

            // Contar reservas activas (pendientes + confirmadas)
            $sql_activas = "SELECT COUNT(*) as total FROM clases 
                           WHERE cliente_id = '$cliente_id' 
                           AND estado IN ('pendiente', 'confirmada')
                           AND fecha >= CURDATE()";
            $resultado_activas = mysqli_query($conexion, $sql_activas);
            $activas = mysqli_fetch_assoc($resultado_activas)['total'];

            // Contar clases programadas futuras
            $sql_programadas = "SELECT COUNT(*) as total FROM clases 
                               WHERE cliente_id = '$cliente_id' 
                               AND estado IN ('pendiente', 'confirmada')
                               AND fecha >= CURDATE()";
            $resultado_programadas = mysqli_query($conexion, $sql_programadas);
            $programadas = mysqli_fetch_assoc($resultado_programadas)['total'];

            // Contar clases completadas
            $sql_completadas = "SELECT COUNT(*) as total FROM clases 
                               WHERE cliente_id = '$cliente_id' 
                               AND estado = 'completada'";
            $resultado_completadas = mysqli_query($conexion, $sql_completadas);
            $completadas = mysqli_fetch_assoc($resultado_completadas)['total'];
            ?>

            <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                <div class="text-3xl font-bold text-amber-600 mb-2"><?php echo $activas; ?></div>
                <p class="text-gray-600 font-medium">Reservas Activas</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2"><?php echo $programadas; ?></div>
                <p class="text-gray-600 font-medium">Clases Programadas</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-lg text-center">
                <div class="text-3xl font-bold text-green-600 mb-2"><?php echo $completadas; ?></div>
                <p class="text-gray-600 font-medium">Actividades Completadas</p>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white mt-16 py-6 shadow-md">
        <div class="container mx-auto px-6 text-center text-gray-600">
            <p>&copy; <?php echo date('Y'); ?> Santuario Equino. Todos los derechos reservados.</p>
        </div>
    </footer>

</body>

</html>
<?php
mysqli_close($conexion);
?>