<?php
// Datos de los jugadores del torneo
$jugadores = 96;
$equipos = 5;
// Calculo del numero de jugadores por equipo
$equiposFormados = intdiv($jugadores, $equipos);
// Calculo de jugadores sin equipo
$jugadoresSinEquipo = $jugadores % $equipos;
// Resultados definitivos
echo "Total de equipos formados: $equiposFormados<br>";
echo "Total de jugadores sin equipo: $jugadoresSinEquipo";