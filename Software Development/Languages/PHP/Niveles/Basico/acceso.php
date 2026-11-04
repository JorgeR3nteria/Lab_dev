<?php
function puedeIngresar(int $edad):bool{
    return $edad >= 18;
    }
$edad = readline("¿Cual es su edad?: ");
if (puedeIngresar($edad)){
    echo "Eres mayor de edad";
} else {
    echo "Eres menor de edad";
}
