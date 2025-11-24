// Variable para controlar el formulario activo
var formularioActivo = 'login';

// Función para cambiar entre login y registro
function cambiarFormulario(tipo) {
    var formLogin = document.getElementById('form-login');
    var formRegistro = document.getElementById('form-registro');
    var btnLogin = document.getElementById('btn-login');
    var btnRegistro = document.getElementById('btn-registro');
    var subtitulo = document.getElementById('subtitulo-form');
    var loginSocial = document.getElementById('login-social');
    var textoCambio = document.getElementById('texto-cambio');
    var btnCambio = document.getElementById('btn-cambio');

    // Si no se especifica tipo, alternar
    if (!tipo) {
        tipo = formularioActivo === 'login' ? 'registro' : 'login';
    }

    if (tipo === 'registro') {
        // Mostrar formulario de registro
        formLogin.classList.add('hidden');
        formRegistro.classList.remove('hidden');
        loginSocial.classList.add('hidden');

        // Cambiar estilos de botones
        btnLogin.classList.remove('bg-white', 'text-amber-600', 'shadow-md');
        btnLogin.classList.add('text-gray-600', 'hover:text-gray-800');

        btnRegistro.classList.remove('text-gray-600', 'hover:text-gray-800');
        btnRegistro.classList.add('bg-white', 'text-amber-600', 'shadow-md');

        // Cambiar textos
        subtitulo.textContent = 'Crea tu cuenta';
        textoCambio.textContent = '¿Ya tienes una cuenta? ';
        btnCambio.textContent = 'Inicia sesión aquí';

        formularioActivo = 'registro';
    } else {
        // Mostrar formulario de login
        formRegistro.classList.add('hidden');
        formLogin.classList.remove('hidden');
        loginSocial.classList.remove('hidden');

        // Cambiar estilos de botones
        btnRegistro.classList.remove('bg-white', 'text-amber-600', 'shadow-md');
        btnRegistro.classList.add('text-gray-600', 'hover:text-gray-800');

        btnLogin.classList.remove('text-gray-600', 'hover:text-gray-800');
        btnLogin.classList.add('bg-white', 'text-amber-600', 'shadow-md');

        // Cambiar textos
        subtitulo.textContent = 'Accede a tu cuenta';
        textoCambio.textContent = '¿No tienes una cuenta? ';
        btnCambio.textContent = 'Regístrate aquí';

        formularioActivo = 'login';
    }
}

// Función para mostrar/ocultar contraseña
function togglePassword(inputId, eyeId) {
    var input = document.getElementById(inputId);
    var eye = document.getElementById(eyeId);

    if (input.type === 'password') {
        input.type = 'text';
        // Cambiar icono a ojo cerrado
        eye.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
    } else {
        input.type = 'password';
        // Cambiar icono a ojo abierto
        eye.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
    }
}

// Validación básica del formulario de registro
document.getElementById('form-registro').addEventListener('submit', function (e) {
    var password = document.getElementById('password-registro').value;
    var confirmar = document.getElementById('confirmar-password').value;

    if (password !== confirmar) {
        e.preventDefault();
        alert('Las contraseñas no coinciden');
        return false;
    }
});