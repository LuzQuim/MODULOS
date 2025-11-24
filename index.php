<?php
// Inicio de sesión si es necesario
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santuario Equino - Inicio</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="min-h-screen bg-gradient-to-b from-amber-50 to-orange-50">

    <!-- Incluir Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Sección Hero -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-amber-100 via-orange-100 to-amber-200"></div>
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-20 w-72 h-72 bg-amber-500 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-20 w-96 h-96 bg-orange-500 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 text-center px-6 max-w-4xl">
            <h1 class="text-6xl md:text-7xl font-bold text-gray-800 mb-6 leading-tight">
                Un Refugio de Amor y <span class="text-amber-600">Esperanza</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-700 mb-10 leading-relaxed">
                Dedicados al cuidado, rescate y rehabilitación de caballos
            </p>
            <button onclick="scrollToSection('about')" class="bg-amber-600 text-white px-8 py-4 rounded-full text-lg font-semibold hover:bg-amber-700 transition-all duration-300 shadow-2xl hover:shadow-amber-500/50 hover:scale-105">
                Conoce Nuestra Historia
            </button>
        </div>
    </section>

    <!-- Sección Quiénes Somos -->
    <section id="about" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center mb-16">
                <h2 class="text-5xl font-bold text-gray-800 mb-6">Quiénes Somos</h2>
                <div class="w-24 h-1 bg-amber-600 mx-auto mb-8"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-12 items-center max-w-6xl mx-auto">
                <div class="space-y-6">
                    <p class="text-lg text-gray-700 leading-relaxed">
                        Nuestro santuario nació del amor incondicional hacia los caballos y el compromiso de ofrecerles una segunda oportunidad de vida.
                    </p>
                    <p class="text-lg text-gray-700 leading-relaxed">
                        Desde 2010, hemos rescatado y rehabilitado más de 200 equinos, brindándoles un hogar seguro donde pueden vivir con dignidad y respeto.
                    </p>
                    <p class="text-lg text-gray-700 leading-relaxed">
                        Creemos que cada caballo merece ser tratado con compasión, y trabajamos incansablemente para garantizar su bienestar físico y emocional.
                    </p>
                </div>
                <div class="relative">
                    <div class="aspect-square bg-gradient-to-br from-amber-200 to-orange-300 rounded-3xl shadow-2xl overflow-hidden">
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-32 h-32 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="grid md:grid-cols-3 gap-8 mt-20 max-w-5xl mx-auto">
                <div class="text-center p-8 bg-amber-50 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="text-5xl font-bold text-amber-600 mb-2">200+</div>
                    <p class="text-gray-700 font-medium">Caballos Rescatados</p>
                </div>
                <div class="text-center p-8 bg-orange-50 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="text-5xl font-bold text-orange-600 mb-2">15</div>
                    <p class="text-gray-700 font-medium">Años de Experiencia</p>
                </div>
                <div class="text-center p-8 bg-amber-50 rounded-2xl hover:shadow-xl transition-shadow duration-300">
                    <div class="text-5xl font-bold text-amber-600 mb-2">50+</div>
                    <p class="text-gray-700 font-medium">Caballos Actuales</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Instalaciones -->
    <section id="facilities" class="py-24 bg-gradient-to-b from-amber-50 to-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center mb-16">
                <h2 class="text-5xl font-bold text-gray-800 mb-6">Nuestras Instalaciones</h2>
                <div class="w-24 h-1 bg-amber-600 mx-auto mb-8"></div>
                <p class="text-xl text-gray-600">
                    Contamos con instalaciones de primer nivel diseñadas para el confort y bienestar de nuestros caballos
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                <!-- Establos -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="h-48 bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center">
                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Establos Amplios</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Establos espaciosos con ventilación natural, diseñados para garantizar el máximo confort y limpieza.
                        </p>
                    </div>
                </div>

                <!-- Pastizales -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="h-48 bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center">
                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Pastizales</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Más de 20 hectáreas de pastizales verdes donde los caballos pueden pastar y socializar libremente.
                        </p>
                    </div>
                </div>

                <!-- Clínica -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="h-48 bg-gradient-to-br from-blue-400 to-cyan-500 flex items-center justify-center">
                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Clínica Veterinaria</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Clínica equipada con tecnología moderna para atención médica especializada las 24 horas.
                        </p>
                    </div>
                </div>

                <!-- Rehabilitación -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="h-48 bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center">
                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Área de Rehabilitación</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Espacios especializados para la recuperación física y emocional de caballos rescatados.
                        </p>
                    </div>
                </div>

                <!-- Pistas -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="h-48 bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center">
                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Pistas de Entrenamiento</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Pistas profesionales para ejercicio y actividades terapéuticas adaptadas a cada caballo.
                        </p>
                    </div>
                </div>

                <!-- Zona descanso -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="h-48 bg-gradient-to-br from-red-400 to-rose-500 flex items-center justify-center">
                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Zona de Descanso</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Áreas sombreadas con refugios naturales para que los caballos descansen cómodamente.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Actividades -->
    <section id="activities" class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center mb-16">
                <h2 class="text-5xl font-bold text-gray-800 mb-6">Actividades</h2>
                <div class="w-24 h-1 bg-amber-600 mx-auto mb-8"></div>
                <p class="text-xl text-gray-600">
                    Organizamos diversas actividades para conectar a la comunidad con nuestros equinos
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- Visitas Guiadas -->
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <svg class="w-12 h-12 text-amber-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Visitas Guiadas</h3>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        Todos los sábados ofrecemos tours guiados donde conocerás la historia de cada uno de nuestros caballos y aprenderás sobre su cuidado.
                    </p>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <span class="text-amber-600 mr-2">•</span>
                            <span>Duración: 2 horas</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-amber-600 mr-2">•</span>
                            <span>Horario: 10:00 AM y 3:00 PM</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-amber-600 mr-2">•</span>
                            <span>Incluye interacción con caballos</span>
                        </li>
                    </ul>
                </div>

                <!-- Voluntariado -->
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <svg class="w-12 h-12 text-green-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Programa de Voluntariado</h3>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        Únete a nuestro equipo de voluntarios y participa directamente en el cuidado diario de los caballos.
                    </p>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">•</span>
                            <span>Alimentación y limpieza</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">•</span>
                            <span>Ejercicio y socialización</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">•</span>
                            <span>Asistencia en eventos</span>
                        </li>
                    </ul>
                </div>

                <!-- Terapia -->
                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <svg class="w-12 h-12 text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Terapia Asistida</h3>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        Ofrecemos sesiones de equinoterapia para niños y adultos con necesidades especiales, promoviendo su bienestar emocional y físico.
                    </p>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <span class="text-blue-600 mr-2">•</span>
                            <span>Sesiones personalizadas</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-600 mr-2">•</span>
                            <span>Profesionales certificados</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-600 mr-2">•</span>
                            <span>Ambiente seguro y controlado</span>
                        </li>
                    </ul>
                </div>

                <!-- Talleres -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <svg class="w-12 h-12 text-purple-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Talleres Educativos</h3>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        Realizamos talleres mensuales sobre cuidado equino, comportamiento animal y bienestar para todas las edades.
                    </p>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">•</span>
                            <span>Nutrición equina</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">•</span>
                            <span>Primeros auxilios</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-purple-600 mr-2">•</span>
                            <span>Lenguaje corporal</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección Servicios -->
    <section id="services" class="py-24 bg-gradient-to-b from-amber-50 to-orange-50">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto text-center mb-16">
                <h2 class="text-5xl font-bold text-gray-800 mb-6">Servicios</h2>
                <div class="w-24 h-1 bg-amber-600 mx-auto mb-8"></div>
                <p class="text-xl text-gray-600">
                    Ofrecemos servicios especializados para el bienestar integral de los equinos
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Rescate -->
                <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Rescate y Rehabilitación</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Rescatamos caballos en situaciones de abandono, maltrato o peligro, proporcionándoles atención médica inmediata y un proceso completo de rehabilitación.
                    </p>
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500">Disponible 24/7</p>
                    </div>
                </div>

                <!-- Adopción -->
                <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Adopción Responsable</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Facilitamos adopciones responsables, asegurándonos de que cada caballo encuentre un hogar definitivo donde reciba el amor y cuidado que merece.
                    </p>
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500">Proceso de evaluación incluido</p>
                    </div>
                </div>

                <!-- Asesoría -->
                <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Asesoría Profesional</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Brindamos asesoría especializada en cuidado equino, nutrición, comportamiento y gestión de establos para propietarios y profesionales.
                    </p>
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500">Consultas personalizadas</p>
                    </div>
                </div>

                <!-- Hospedaje -->
                <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Hospedaje Temporal</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Ofrecemos alojamiento temporal para caballos que necesitan un lugar seguro mientras sus dueños resuelven situaciones especiales.
                    </p>
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500">Cuidado profesional garantizado</p>
                    </div>
                </div>

                <!-- Atención Veterinaria -->
                <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Atención Veterinaria</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Contamos con servicios veterinarios especializados que incluyen chequeos regulares, emergencias, cirugías y tratamientos preventivos.
                    </p>
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500">Equipo médico certificado</p>
                    </div>
                </div>

                <!-- Eventos -->
                <div class="bg-white p-8 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Eventos y Retiros</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Organizamos eventos corporativos, retiros de bienestar y celebraciones especiales en nuestras instalaciones rodeadas de naturaleza.
                    </p>
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500">Experiencias únicas</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Incluir Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- JavaScript -->
    <script src="js/scripts.js"></script>
</body>

</html>