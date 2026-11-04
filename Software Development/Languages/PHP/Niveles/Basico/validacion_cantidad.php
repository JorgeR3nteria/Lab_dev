<?php
function validarCantidad(int $cantidad):bool{
    return $cantidad>=1 && $cantidad<=50;
}
$cantidad = (int) readline("¿Cuántas unidades desea comprar?: ");
while (!validarCantidad($cantidad)){
    echo "Cantidad inválida. Intente nuevamente.";
    echo "Ingrese una cantidad de 1 hasta 50";
    $cantidad = (int) readline("¿Cuántas unidades desea comprar?: ");
}
echo "Cantidad registrada correctamente";