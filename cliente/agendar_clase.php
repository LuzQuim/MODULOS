<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea cliente
requerir_rol('cliente');

// Obtener todos los instructores
$sql_instructores = "SELECT id, nombre, email FROM usuarios WHERE rol = 'instructor' AND activo = 1 ORDER BY nombre";
$resultado_instructores = mysqli_query($conexion, $sql_instructores);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Clase - Santuario Equino</title>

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
                        <h1 class="text-xl font-bold text-gray-800">Agendar Clase</h1>
                        <p class="text-sm text-gray-600">Selecciona instructor y horario</p>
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

        <div class="max-w-6xl mx-auto">

            <!-- Paso 1: Seleccionar Instructor -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-amber-500 text-white rounded-full flex items-center justify-center font-bold mr-4">1</div>
                    <h2 class="text-2xl font-bold text-gray-800">Selecciona un Instructor</h2>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php while ($instructor = mysqli_fetch_assoc($resultado_instructores)): ?>
                        <div class="border-2 border-gray-200 rounded-xl p-6 hover:border-amber-500 transition-all cursor-pointer instructor-card"
                            data-instructor-id="<?php echo $instructor['id']; ?>"
                            data-instructor-nombre="<?php echo $instructor['nombre']; ?>"
                            onclick="seleccionarInstructor(<?php echo $instructor['id']; ?>, '<?php echo $instructor['nombre']; ?>')">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo $instructor['nombre']; ?></h3>
                                <p class="text-sm text-gray-600 mb-4"><?php echo $instructor['email']; ?></p>
                                <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                                    Instructor Certificado
                                </span>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Paso 2: Seleccionar Fecha y Hora -->
            <div id="seccion-horarios" class="bg-white rounded-2xl shadow-xl p-8 hidden">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-amber-500 text-white rounded-full flex items-center justify-center font-bold mr-4">2</div>
                    <h2 class="text-2xl font-bold text-gray-800">Selecciona Fecha y Horario</h2>
                </div>

                <div class="mb-6 p-4 bg-blue-50 rounded-xl">
                    <p class="text-blue-800 font-medium">
                        Instructor seleccionado: <span id="nombre-instructor-seleccionado" class="font-bold"></span>
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Selección de Fecha -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Selecciona una Fecha:</label>
                        <input
                            type="date"
                            id="fecha-clase"
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all outline-none"
                            min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                            onchange="cargarHorarios()">
                        <p class="text-sm text-gray-500 mt-2">* Las clases deben agendarse con al menos 24 horas de anticipación</p>
                    </div>

                    <!-- Horarios Disponibles -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Horarios Disponibles:</label>
                        <div id="horarios-disponibles" class="space-y-2">
                            <p class="text-gray-500 text-center py-8">Selecciona una fecha para ver los horarios disponibles</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paso 3: Confirmación -->
            <div id="seccion-confirmacion" class="bg-white rounded-2xl shadow-xl p-8 mt-8 hidden">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-amber-500 text-white rounded-full flex items-center justify-center font-bold mr-4">3</div>
                    <h2 class="text-2xl font-bold text-gray-800">Confirmar Reserva</h2>
                </div>

                <form id="form-agendar" action="procesar_clase.php" method="POST">
                    <input type="hidden" id="instructor-id-hidden" name="instructor_id">
                    <input type="hidden" id="fecha-hidden" name="fecha">
                    <input type="hidden" id="hora-hidden" name="hora_inicio">

                    <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl p-6 mb-6">
                        <h3 class="font-bold text-gray-800 mb-4 text-lg">Resumen de tu Clase:</h3>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-amber-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="text-gray-700"><strong>Instructor:</strong> <span id="resumen-instructor"></span></span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-amber-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-gray-700"><strong>Fecha:</strong> <span id="resumen-fecha"></span></span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-amber-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-gray-700"><strong>Horario:</strong> <span id="resumen-hora"></span></span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-amber-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-gray-700"><strong>Duración:</strong> 1 hora</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="notas" class="block text-sm font-bold text-gray-700 mb-2">
                            Notas adicionales (opcional):
                        </label>
                        <textarea
                            id="notas"
                            name="notas"
                            rows="4"
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all outline-none"
                            placeholder="Ej: Primera clase, necesito equipo especial, etc."></textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-amber-500 to-orange-500 text-white py-4 rounded-xl font-bold text-lg hover:from-amber-600 hover:to-orange-600 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Confirmar y Agendar Clase
                    </button>
                </form>
            </div>

        </div>
    </main>

    <!-- JavaScript -->
    <script>
        let instructorSeleccionado = null;
        let fechaSeleccionada = null;
        let horaSeleccionada = null;

        function seleccionarInstructor(id, nombre) {
            instructorSeleccionado = id;

            // Quitar selección de todos los cards
            document.querySelectorAll('.instructor-card').forEach(card => {
                card.classList.remove('border-amber-500', 'bg-amber-50');
            });

            // Agregar selección al card clickeado
            event.currentTarget.classList.add('border-amber-500', 'bg-amber-50');

            // Mostrar sección de horarios
            document.getElementById('seccion-horarios').classList.remove('hidden');
            document.getElementById('nombre-instructor-seleccionado').textContent = nombre;

            // Scroll suave a la sección de horarios
            document.getElementById('seccion-horarios').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        function cargarHorarios() {
            fechaSeleccionada = document.getElementById('fecha-clase').value;

            if (!fechaSeleccionada || !instructorSeleccionado) {
                return;
            }

            // Hacer petición AJAX para obtener horarios disponibles
            fetch('obtener_horarios.php?instructor_id=' + instructorSeleccionado + '&fecha=' + fechaSeleccionada)
                .then(response => response.json())
                .then(data => {
                    mostrarHorarios(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('horarios-disponibles').innerHTML =
                        '<p class="text-red-500 text-center py-4">Error al cargar horarios</p>';
                });
        }

        function mostrarHorarios(horarios) {
            const container = document.getElementById('horarios-disponibles');

            if (horarios.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center py-4">No hay horarios disponibles para esta fecha</p>';
                return;
            }

            let html = '';
            horarios.forEach(horario => {
                html += `
                    <button 
                        type="button"
                        onclick="seleccionarHorario('${horario.hora}', '${horario.hora_fin}')"
                        class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 hover:border-amber-500 hover:bg-amber-50 transition-all text-left horario-btn"
                        data-hora="${horario.hora}">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-gray-800">${horario.hora} - ${horario.hora_fin}</span>
                            <span class="text-sm text-green-600 font-medium">Disponible</span>
                        </div>
                    </button>
                `;
            });

            container.innerHTML = html;
        }

        function seleccionarHorario(hora, horaFin) {
            horaSeleccionada = hora;

            // Quitar selección de todos los botones
            document.querySelectorAll('.horario-btn').forEach(btn => {
                btn.classList.remove('border-amber-500', 'bg-amber-50');
            });

            // Agregar selección al botón clickeado
            event.currentTarget.classList.add('border-amber-500', 'bg-amber-50');

            // Llenar datos del resumen
            document.getElementById('resumen-instructor').textContent = document.getElementById('nombre-instructor-seleccionado').textContent;
            document.getElementById('resumen-fecha').textContent = formatearFecha(fechaSeleccionada);
            document.getElementById('resumen-hora').textContent = hora + ' - ' + horaFin;

            // Llenar campos ocultos del formulario
            document.getElementById('instructor-id-hidden').value = instructorSeleccionado;
            document.getElementById('fecha-hidden').value = fechaSeleccionada;
            document.getElementById('hora-hidden').value = hora;

            // Mostrar sección de confirmación
            document.getElementById('seccion-confirmacion').classList.remove('hidden');

            // Scroll suave a la sección de confirmación
            document.getElementById('seccion-confirmacion').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        function formatearFecha(fecha) {
            const opciones = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const fechaObj = new Date(fecha + 'T00:00:00');
            return fechaObj.toLocaleDateString('es-ES', opciones);
        }
    </script>

</body>

</html>
<?php
mysqli_close($conexion);
?>