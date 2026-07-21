<?php
// Información de camas
$camasDisponibles = 120;
$camasOcupadas = 18;
$camasLiberadas = 7;
// Operaciones 
$camasDisponibles -= $camasOcupadas;
$camasDisponibles += $camasLiberadas;

// Mostrando resultados
echo "Total de camas disponibles: $camasDisponibles" ;
