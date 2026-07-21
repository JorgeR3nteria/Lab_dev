<?php
// Información del saldo a retirar.
$nombreCliente = readline ("¿Cuál es su nombre? ");
$saldoDisponible = readline ("¿Cuánto dinero desea retirar?" );

// Validación de saldo disponible para autorizar retiro
if ($saldoDisponible >= 100000){
    echo "Retiro autorizado";
}else{
    echo "Saldo insuficiente.";
}
