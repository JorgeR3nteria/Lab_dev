<?php
// Sistema de registro para gimnasio
$nombreCliente = readline("¿Cual es su nombre?: ");
$edadCliente = readline("Cual es su edad?: ");
$membresiaPremium = readline("¿Cuenta con membresia premium? (si, no): ");
$tiempoMembresia = readline("Hace cuanto cuenta con la membresia?: ");

// Análisis de la información para adquirir promoción
if (($edadCliente >= 18 && $membresiaPremium == "si") || (int) $tiempoMembresia >= 12){
    $resultado = "Promoción obtenida";
    echo "¡Felicitaciones $nombreCliente!<br>Has obtenido la promoción especial del gimnasio.<br>";
    echo "Eres miembro hace $tiempoMembresia meses<br>";
}else{
    $resultado = "Promoción no obtenida";
    echo "Gracias por registrarte.<br>Por el momento no aplicas para la promoción.<br>";
}

// Visualización completa de la información del cliente
echo "-------- RESUMEN --------";
echo "<br>Nombre: $nombreCliente.<br>Edad: $edadCliente.<br>Antiguedad: $tiempoMembresia meses<br>Premium: $membresiaPremium.<br>Resultado: $resultado<br>";
echo "-------------------------";