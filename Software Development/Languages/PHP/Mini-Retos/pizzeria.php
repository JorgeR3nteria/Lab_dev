<?php
// Información del cliente
$nombreCliente = "Juan Perez";
$direccionCliente = "calle siempreviva 123";
$telefonoCliente = "1234567890";
// Información del pedido
$tipoPizza = "Pepperoni y Queso";
$precioPizza = 14.99;
$tiempoPreparacion = 20;
$tamanoPizza = "Mediana";
$tipoPago = "Efectivo";
$disponibilidadPizza = true;
// Información del repartidor
$nombreRepartidor = "Carlos Ramirez";
$tipoVehiculo = "Motocicleta";
// Información del pedido
echo "El cliente $nombreCliente realizo un pedido de una pizza $tamanoPizza de $tipoPizza por un precio de $precioPizza, la pizza cuenta con el tipo de pizza disponible $disponibilidadPizza, la cual se tardara en prepararse unos $tiempoPreparacion minutos.<br>El repartidor $nombreRepartidor realizara la entrega en el domicilio $direccionCliente en su $tipoVehiculo, el cual se pagara con $tipoPago.";