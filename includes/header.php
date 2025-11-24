<header class="fixed top-0 w-full bg-white/95 backdrop-blur-sm shadow-md z-50 transition-all duration-300">
    <nav class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <svg class="w-8 h-8 text-amber-600" fill="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
                <span class="text-2xl font-bold text-gray-800">Santuario Equino</span>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center space-x-8">
                <button onclick="scrollToSection('about')" class="text-gray-700 hover:text-amber-600 transition-colors font-medium">
                    Quiénes Somos
                </button>
                <button onclick="scrollToSection('facilities')" class="text-gray-700 hover:text-amber-600 transition-colors font-medium">
                    Instalaciones
                </button>
                <button onclick="scrollToSection('activities')" class="text-gray-700 hover:text-amber-600 transition-colors font-medium">
                    Actividades
                </button>
                <button onclick="scrollToSection('services')" class="text-gray-700 hover:text-amber-600 transition-colors font-medium">
                    Servicios
                </button>
                <a href="login.php" class="bg-amber-600 text-white px-6 py-2 rounded-full hover:bg-amber-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                    Ingresar
                </a>
            </div>

            <!-- Botón Menú Móvil -->
            <button class="md:hidden text-gray-700" onclick="toggleMenu()">
                <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Menú Móvil -->
        <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4 space-y-3">
            <button onclick="scrollToSection('about')" class="block w-full text-left text-gray-700 hover:text-amber-600 transition-colors font-medium py-2">
                Quiénes Somos
            </button>
            <button onclick="scrollToSection('facilities')" class="block w-full text-left text-gray-700 hover:text-amber-600 transition-colors font-medium py-2">
                Instalaciones
            </button>
            <button onclick="scrollToSection('activities')" class="block w-full text-left text-gray-700 hover:text-amber-600 transition-colors font-medium py-2">
                Actividades
            </button>
            <button onclick="scrollToSection('services')" class="block w-full text-left text-gray-700 hover:text-amber-600 transition-colors font-medium py-2">
                Servicios
            </button>
            <a href="login.php" class="block w-full bg-amber-600 text-white px-6 py-2 rounded-full hover:bg-amber-700 transition-all duration-300 text-center">
                Ingresar
            </a>
        </div>
    </nav>
</header>