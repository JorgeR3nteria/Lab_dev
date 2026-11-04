<?php
function calculoPrecio(float $precio, int $cantidad): float{
    return $precio * $cantidad;
}
$precio = readline("Ingrese el precio del producto: ");
$cantidad = readline("Cuantos productos desea comprar: ");
$total = calculoPrecio($precio, $cantidad);
echo "Total: " .$total;