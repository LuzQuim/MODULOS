<?php
// Archivo para generar contraseñas encriptadas
// ELIMINAR ESTE ARCHIVO DESPUÉS DE USARLO

// Contraseñas que queremos encriptar
$passwords = array(
    'admin123',
    'instructor123',
    'cliente123'
);

echo "<h2>Contraseñas Encriptadas:</h2>";
echo "<p style='color: red;'><strong>IMPORTANTE: Elimina este archivo después de usarlo</strong></p>";
echo "<hr>";

foreach ($passwords as $pass) {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    echo "<strong>Contraseña:</strong> $pass<br>";
    echo "<strong>Hash:</strong> <input type='text' value='$hash' style='width: 500px;'><br><br>";
}

echo "<hr>";
echo "<h3>SQL para actualizar usuarios:</h3>";
echo "<pre>";
echo "-- Actualizar Administrador\n";
echo "UPDATE usuarios SET password = '" . password_hash('admin123', PASSWORD_DEFAULT) . "' WHERE email = 'admin@santuarioequino.com';\n\n";

echo "-- Actualizar Instructor\n";
echo "UPDATE usuarios SET password = '" . password_hash('instructor123', PASSWORD_DEFAULT) . "' WHERE email = 'instructor@santuarioequino.com';\n\n";

echo "-- Actualizar Cliente\n";
echo "UPDATE usuarios SET password = '" . password_hash('cliente123', PASSWORD_DEFAULT) . "' WHERE email = 'cliente@santuarioequino.com';\n";
echo "</pre>";
