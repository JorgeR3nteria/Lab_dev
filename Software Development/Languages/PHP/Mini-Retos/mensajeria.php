<?php
// Datos basicos del pedido
$nombreCliente = readline("¿Cual es su nombre? ");
$pesoPaquete = readline("¿Cuanto pesa el paquete a enviar? ");
// Clasificación del peso del paquete
if ($pesoPaquete <= 5){
    echo "$nombreCliente esta enviando un paquete ligero";
} else if($pesoPaquete <= 20){
    echo "$nombreCliente enviara un paquete estandar";
} else{
    echo "$nombreCliente enviara un paquete pesado";
}