<?php
$nombreVisitante = readline("Cual es su nombre: ");
$edadVisitante = readline("Cual es su edad: ");

if ($edadVisitante >= 18){
    echo "Bienvenido al cine, $nombreVisitante disfruta la función";
}else{
    echo "Lo sentimos $nombreVisitante, esta pelicula es solo para mayores de edad.";
}