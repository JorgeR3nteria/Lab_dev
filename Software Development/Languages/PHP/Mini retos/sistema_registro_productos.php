<?php
// Validación de los valores ingresados de los productos
function validarPrecio(float $precio):bool{
    return $precio>1 && $precio<=10000000;
}
function validarCantidad(int $cantidad):bool{
    return $cantidad>1 && $cantidad<=1000;
}
function calcularTotal(float $precio, int $cantidad):float{
    return $precio * $cantidad;
}
// Datos basicos para registrar producto en el sistema
$nombreProducto = readline("Ingrese el nombre producto: ");
$precioProducto = (float) readline("¿Ingrese valor producto?: ");
$cantidadProducto = (int) readline("¿Cuantos productos llegarón?: ");
// Procesamiento de la información
while (!validarPrecio($precioProducto)){
    echo "Valor fuera del rango. Ingrese valores hasta 10000000";
    $precioProducto = (float) readline("¿Ingrese valor producto?: ");
}
while (!validarCantidad($cantidadProducto)){
    echo "Cantidad fuera del rango. Cantidad limite de 1000";
    $cantidadProducto = (int) readline("¿Cuantos productos llegarón?: ");
}
$total = calcularTotal($precioProducto, $cantidadProducto);
// Visualización de los productos registrados
echo "========== PRODUCTO ==========\n";
echo "Producto ingresado: " .$nombreProducto;
echo "\nPrecio producto: " .$precioProducto;
echo "\nCantidad de producto: " .$cantidadProducto;
echo "\nTotal producto: " .$total;