<?php
// Sistema para maquina de bebidas de una cafetería
$opcion = 3;
// Captura de selección de bebida
$bebida = match ($opcion){
    1 => "Café",
    2 => "Chocolate",
    3 => "Té",
    4 => "Capuccino",
    default => "Bebida no disponible"
};
echo $bebida;
