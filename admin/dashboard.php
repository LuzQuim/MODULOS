<?php
session_start();

// Incluir archivos necesarios
include '../config/database.php';
include '../config/funciones.php';

// Verificar que sea administrador
requerir_rol('administrador');

// Obtener todos los usuarios
$sql = "SELECT id, nombre, email, rol, fecha_registro, activo FROM usuarios ORDER BY fecha_registro DESC";
$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador - Santuario Equino</title>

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
                        <h1 class="text-xl font-bold text-gray-800">Panel Administrador</h1>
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

        <!-- Título -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Gestión de Usuarios</h2>
            <p class="text-gray-600">Administra los roles y permisos de los usuarios del sistema</p>
        </div>

        <!-- Tabla de Usuarios -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-amber-500 to-orange-500 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold">ID</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Nombre</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Rol</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Fecha Registro</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Estado</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php while ($usuario = mysqli_fetch_assoc($resultado)): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo $usuario['id']; ?></td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo $usuario['nombre']; ?></td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo $usuario['email']; ?></td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    <?php
                                    if ($usuario['rol'] == 'administrador') echo 'bg-red-100 text-red-700';
                                    else if ($usuario['rol'] == 'instructor') echo 'bg-blue-100 text-blue-700';
                                    else echo 'bg-green-100 text-green-700';
                                    ?>">
                                        <?php echo ucfirst($usuario['rol']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $usuario['activo'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'; ?>">
                                        <?php echo $usuario['activo'] ? 'Activo' : 'Inactivo'; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button
                                        onclick="abrirModal(<?php echo $usuario['id']; ?>, '<?php echo $usuario['nombre']; ?>', '<?php echo $usuario['rol']; ?>')"
                                        class="bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600 transition-colors text-sm font-medium">
                                        Editar Rol
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="grid md:grid-cols-3 gap-6 mt-8">
            <?php
            // Contar usuarios por rol
            $sql_stats = "SELECT rol, COUNT(*) as total FROM usuarios WHERE activo = 1 GROUP BY rol";
            $resultado_stats = mysqli_query($conexion, $sql_stats);
            $stats = array();
            while ($row = mysqli_fetch_assoc($resultado_stats)) {
                $stats[$row['rol']] = $row['total'];
            }
            ?>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Administradores</p>
                        <p class="text-3xl font-bold text-red-600"><?php echo isset($stats['administrador']) ? $stats['administrador'] : 0; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Instructores</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo isset($stats['instructor']) ? $stats['instructor'] : 0; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Clientes</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo isset($stats['cliente']) ? $stats['cliente'] : 0; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- Modal para Editar Rol -->
    <div id="modal-editar" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Editar Rol de Usuario</h3>

            <form id="form-editar-rol" action="editar_rol.php" method="POST">
                <input type="hidden" id="usuario-id" name="usuario_id">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Usuario:</label>
                    <p id="usuario-nombre" class="text-lg font-semibold text-gray-900"></p>
                </div>

                <div class="mb-6">
                    <label for="nuevo-rol" class="block text-sm font-medium text-gray-700 mb-2">
                        Nuevo Rol:
                    </label>
                    <select
                        id="nuevo-rol"
                        name="nuevo_rol"
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all outline-none"
                        required>
                        <option value="cliente">Cliente</option>
                        <option value="instructor">Instructor</option>
                        <option value="administrador">Administrador</option>
                    </select>
                </div>

                <div class="flex space-x-4">
                    <button
                        type="button"
                        onclick="cerrarModal()"
                        class="flex-1 bg-gray-300 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-400 transition-colors font-medium">
                        Cancelar
                    </button>
                    <button
                        type="submit"
                        class="flex-1 bg-gradient-to-r from-amber-500 to-orange-500 text-white px-6 py-3 rounded-xl hover:from-amber-600 hover:to-orange-600 transition-all font-medium">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function abrirModal(id, nombre, rol) {
            document.getElementById('usuario-id').value = id;
            document.getElementById('usuario-nombre').textContent = nombre;
            document.getElementById('nuevo-rol').value = rol;
            document.getElementById('modal-editar').classList.remove('hidden');
        }

        function cerrarModal() {
            document.getElementById('modal-editar').classList.add('hidden');
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('modal-editar').addEventListener('click', function(e) {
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