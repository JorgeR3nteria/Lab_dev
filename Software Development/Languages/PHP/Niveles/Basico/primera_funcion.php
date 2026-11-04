<?php
// Captura de nombre del usuario para la personalización de la bienvenida
$nombreUsuario = readline("¿Cual es su nombre?: ");
function mostrarBienvenida($nombreUsuario){
    echo "Bienvenido, $nombreUsuario.\nNos alegra tenerte en nuestra plataforma.";
}
mostrarBienvenida($nombreUsuario);