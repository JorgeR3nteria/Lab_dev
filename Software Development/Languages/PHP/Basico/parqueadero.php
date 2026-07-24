<?php
// Sistema de ingreso para parqueadero
$pagoRealizado = true;
// Verificación del pago para acceder al parqueadero
$resultadoPago = ($pagoRealizado) ? "Puede ingresar al parqueadero." : "Debe realizar el pago antes de ingresar.";
echo $resultadoPago;