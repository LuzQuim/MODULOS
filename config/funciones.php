<?php
// Funciones auxiliares del sistema

// Verificar si el usuario está logueado
function esta_logueado()
{
    return isset($_SESSION['logueado']) && $_SESSION['logueado'] === true;
}

// Verificar si el usuario tiene un rol específico
function tiene_rol($rol)
{
    if (!esta_logueado()) {
        return false;
    }
    return $_SESSION['usuario_rol'] === $rol;
}

// Redirigir si no está logueado
function requerir_login()
{
    if (!esta_logueado()) {
        header("Location: ../login.php");
        exit();
    }
}

// Redirigir si no tiene el rol adecuado
function requerir_rol($rol)
{
    requerir_login();
    if (!tiene_rol($rol)) {
        header("Location: ../index.php");
        exit();
    }
}

// Obtener nombre del usuario actual
function obtener_nombre_usuario()
{
    return esta_logueado() ? $_SESSION['usuario_nombre'] : '';
}

// Obtener rol del usuario actual
function obtener_rol_usuario()
{
    return esta_logueado() ? $_SESSION['usuario_rol'] : '';
}

// Limpiar datos de entrada
function limpiar_entrada($dato)
{
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato);
    return $dato;
}
