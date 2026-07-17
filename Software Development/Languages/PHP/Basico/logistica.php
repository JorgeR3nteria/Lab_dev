<?php
// Peso del camión en Kg
$pesoCamion = 850;
// Peso de la carga
$pesoAlimentos = 320;
$pesoMedicamentos = 185;
$pesoRopa = 140;
// Calculo del peso total
$pesoTotal = $pesoAlimentos + $pesoMedicamentos + $pesoRopa;
$capacidadLibre = $pesoCamion - $pesoTotal;
// Mostrar el resultado
echo "Peso total de la carga: $pesoTotal kg<br>";
echo "La capacidad libre del camión es: $capacidadLibre kg";