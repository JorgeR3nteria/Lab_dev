<?php
// Listado de computadores programados para mantenimiento
$equipos = ["Dell", "Lenovo", "HP", "ASUS", "Acer"];
// Visualización de equipos revisados
foreach ($equipos as $equipo){
    echo "Realizando mantenimiento a: Equipo " . $equipo . "<br>"; 
}
echo "Todos los equipos fueron revisados.";