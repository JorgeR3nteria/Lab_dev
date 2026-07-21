<?php
// Datos del jugador
$nivelJugador = 18;
//Validación del rango del jugador
if ($nivelJugador >= 20){
    echo"Eres un jugador experto.";
} else if($nivelJugador >= 10){
    echo "Eres un jugador promedio.";
} else{
    echo "Eres un jugador principiante.";
}
