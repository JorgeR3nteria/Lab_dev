<?php
// Sistema para plataforma de streaming
$nombreUsuario = readline("¿Cual es su nombre? ");
$suscripcionActiva = true;
// Verificación estado de suscripción
$estado = ($suscripcionActiva) ? "Acceso permitido" : "Suscripción inactiva";
// Visualización datos del usuario
echo "Usuario: $nombreUsuario<br>";
echo "Estado: $estado";