<?php
// Menu para consultar estado del pedido
$opciones = readline("¿Que procedimiento desea consultar? ");
switch ($opciones){
    case 1:
        echo "Tu pedido fue recibido por la central de despacho";
        break;
    case 2:
        echo "Estamos preparando tu pedido";
        break;
    case 3:
        echo "Tu pedido se encuentra en camino";
        break;
    case 4:
        echo "Tu pedido ha sido entregado";
        break;
}