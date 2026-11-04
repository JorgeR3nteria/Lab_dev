<?php
function validarEdad(int $edad):bool{
    return $edad>=1 && $edad<=120;
}
$edad = (int) readline("¿Cual es su edad?: ");
while (!validarEdad($edad)){
    echo "Edad invalida, intente nuevamente.";
    echo "\nIngrese una edad dentro del rango 1 a 120 años";
    $edad = (int) readline("\n¿Cual es su edad?: ");
}
echo "Edad registrada correctamente";