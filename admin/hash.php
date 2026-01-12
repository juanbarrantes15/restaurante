<?php
// Escribe aquí la contraseña que quieres encriptar
$password = "123";  

// Genera el hash usando el algoritmo recomendado por PHP
$hash = password_hash($password, PASSWORD_DEFAULT);

// Muestra el resultado
echo "Contraseña original: " . $password . "<br>";
echo "Hash generado: " . $hash;
