<?php 
// Datos del usuario para ingresar al parque acuático
$nombre = readline("¿Cual es su nombre? ");
$estatura = readline("¿Cuanto mide? ");
$edad = readline("¿Cual es su edad? ");
// Verificando si cumple con los requisitos para acceder al parque acuático
if ((float) $edad >=12 && (float) $estatura >= 1.40){
    echo "Bienvenido a la atracción $nombre.";
} else{
    echo "Lo sentimos $nombre, no cumples los requisitos para ingresar.";
}