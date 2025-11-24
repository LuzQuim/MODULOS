// Función para scroll suave a las secciones
function scrollToSection(id) {
    var elemento = document.getElementById(id);
    if (elemento) {
        elemento.scrollIntoView({ behavior: 'smooth' });
        // Cerrar menú móvil si está abierto
        var mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
            toggleMenu();
        }
    }
}

// Función para toggle del menú móvil
function toggleMenu() {
    var mobileMenu = document.getElementById('mobile-menu');
    var menuIcon = document.getElementById('menu-icon');
    var closeIcon = document.getElementById('close-icon');

    if (mobileMenu.classList.contains('hidden')) {
        mobileMenu.classList.remove('hidden');
        menuIcon.classList.add('hidden');
        closeIcon.classList.remove('hidden');
    } else {
        mobileMenu.classList.add('hidden');
        menuIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
    }
}

// Cerrar menú móvil al hacer clic fuera de él
document.addEventListener('click', function (event) {
    var mobileMenu = document.getElementById('mobile-menu');
    var nav = document.querySelector('nav');

    if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
        if (!nav.contains(event.target)) {
            toggleMenu();
        }
    }
});

// Agregar padding al body para compensar el header fijo
window.addEventListener('load', function () {
    var header = document.querySelector('header');
    if (header) {
        var headerHeight = header.offsetHeight;
        document.body.style.paddingTop = headerHeight + 'px';
    }
});