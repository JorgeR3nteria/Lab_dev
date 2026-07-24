<?php
// Sistema de seguimiento logistico
$nombreCliente = readline ("¿Cual es su nombre? ");
$numeroGuia = readline ("¿Cual es su numero de guia? ");
$inspeccionAprobada = true;
// Sistema de verificación guia
$resultadoInspeccion = ($inspeccionAprobada) ? "Paquete aprobado para envío" : "Paquete retenido para revisión";
// Resumen final del seguimiento guia
echo "<h2>RESUMEN</h2>";
echo "Nombre: $nombreCliente<br>";
echo "Numero Guia: $numeroGuia<br>";
echo "Estado paquete: $resultadoInspeccion";