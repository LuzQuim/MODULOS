<?php
// Inicio de sesión
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santuario Equino - Iniciar Sesión</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <div class="min-h-screen bg-gradient-to-br from-amber-50 via-orange-50 to-amber-100 flex items-center justify-center p-6 relative overflow-hidden">
        <!-- Efectos de fondo -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-20 w-96 h-96 bg-amber-500 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 right-20 w-96 h-96 bg-orange-500 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <!-- Botón Volver -->
        <a href="index.php" class="absolute top-6 left-6 flex items-center space-x-2 text-gray-700 hover:text-amber-600 transition-colors group z-10">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Volver al inicio</span>
        </a>

        <!-- Contenedor Principal -->
        <div class="w-full max-w-md relative z-10">
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <!-- Header del formulario -->
                <div class="bg-gradient-to-r from-amber-500 to-orange-500 p-8 text-white text-center">
                    <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <svg class="w-9 h-9 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-3xl font-bold mb-2">Santuario Equino</h2>
                    <p class="text-amber-100" id="subtitulo-form">Accede a tu cuenta</p>
                </div>

                <!-- Contenido del formulario -->
                <div class="p-8">
                    <!-- Mensajes de error o éxito -->
                    <?php if (isset($_SESSION['mensaje'])): ?>
                        <div class="mb-4 p-4 rounded-xl <?php echo $_SESSION['tipo_mensaje'] == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                            <?php
                            echo $_SESSION['mensaje'];
                            unset($_SESSION['mensaje']);
                            unset($_SESSION['tipo_mensaje']);
                            ?>
                        </div>
                    <?php endif; ?>

                    <!-- Selector Login/Registro -->
                    <div class="flex mb-6 bg-gray-100 rounded-full p-1">
                        <button
                            onclick="cambiarFormulario('login')"
                            id="btn-login"
                            class="flex-1 py-2 rounded-full font-medium transition-all duration-300 bg-white text-amber-600 shadow-md">
                            Iniciar Sesión
                        </button>
                        <button
                            onclick="cambiarFormulario('registro')"
                            id="btn-registro"
                            class="flex-1 py-2 rounded-full font-medium transition-all duration-300 text-gray-600 hover:text-gray-800">
                            Registrarse
                        </button>
                    </div>

                    <!-- Formulario de Login -->
                    <form id="form-login" action="procesar_login.php" method="POST" class="space-y-5">

                        <!-- Email -->
                        <div>
                            <label for="email-login" class="block text-sm font-medium text-gray-700 mb-2">
                                Correo Electrónico
                            </label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <input
                                    type="email"
                                    id="email-login"
                                    name="email"
                                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all outline-none"
                                    placeholder="tu@email.com"
                                    required>
                            </div>
                        </div>

                        <!-- Contraseña -->
                        <div>
                            <label for="password-login" class="block text-sm font-medium text-gray-700 mb-2">
                                Contraseña
                            </label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <input
                                    type="password"
                                    id="password-login"
                                    name="password"
                                    class="w-full pl-11 pr-12 py-3 rounded-xl border border-gray-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all outline-none"
                                    placeholder="••••••••"
                                    required>
                                <button
                                    type="button"
                                    onclick="togglePassword('password-login', 'eye-login')"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                                    <svg id="eye-login" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Recordarme y Olvidé contraseña -->
                        <div class="flex items-center justify-between text-sm">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="recordar"
                                    class="w-4 h-4 text-amber-600 border-gray-300 rounded focus:ring-amber-500">
                                <span class="text-gray-600">Recordarme</span>
                            </label>
                        </div>

                        <!-- Botón Submit -->
                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-amber-500 to-orange-500 text-white py-3 rounded-xl font-semibold hover:from-amber-600 hover:to-orange-600 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98]">
                            Iniciar Sesión
                        </button>
                    </form>

                    <!-- Formulario de Registro (Oculto por defecto) -->
                    <form id="form-registro" action="procesar_registro.php" method="POST" class="space-y-5 hidden">

                        <!-- Nombre Completo -->
                        <div>
                            <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre Completo
                            </label>
                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all outline-none"
                                placeholder="Tu nombre">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email-registro" class="block text-sm font-medium text-gray-700 mb-2">
                                Correo Electrónico
                            </label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <input
                                    type="email"
                                    id="email-registro"
                                    name="email"
                                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all outline-none"
                                    placeholder="tu@email.com">
                            </div>
                        </div>

                        <!-- Contraseña -->
                        <div>
                            <label for="password-registro" class="block text-sm font-medium text-gray-700 mb-2">
                                Contraseña
                            </label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <input
                                    type="password"
                                    id="password-registro"
                                    name="password"
                                    class="w-full pl-11 pr-12 py-3 rounded-xl border border-gray-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all outline-none"
                                    placeholder="••••••••">
                                <button
                                    type="button"
                                    onclick="togglePassword('password-registro', 'eye-registro')"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                                    <svg id="eye-registro" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Confirmar Contraseña -->
                        <div>
                            <label for="confirmar-password" class="block text-sm font-medium text-gray-700 mb-2">
                                Confirmar Contraseña
                            </label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <input
                                    type="password"
                                    id="confirmar-password"
                                    name="confirmar_password"
                                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 transition-all outline-none"
                                    placeholder="••••••••">
                            </div>
                        </div>

                        <!-- Botón Submit -->
                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-amber-500 to-orange-500 text-white py-3 rounded-xl font-semibold hover:from-amber-600 hover:to-orange-600 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98]">
                            Crear Cuenta
                        </button>
                    </form>
                </div>
            </div>

            <!-- Texto inferior -->
            <p class="text-center mt-6 text-gray-600">
                <span id="texto-cambio">¿No tienes una cuenta? </span>
                <button
                    onclick="cambiarFormulario()"
                    id="btn-cambio"
                    class="text-amber-600 hover:text-amber-700 font-semibold transition-colors">
                    Regístrate aquí
                </button>
            </p>
        </div>
    </div>

    <!-- JavaScript para el login -->
    <script src="js/login.js"></script>
</body>

</html>