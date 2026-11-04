<?php
function clasificarEmpleado(int $edadProfesion):String{
    if ($edadProfesion>=18 && $edadProfesion<=25){
        return "Junior";
    } elseif ($edadProfesion>=26 && $edadProfesion<=40){
        return "Profesional";
    } elseif ($edadProfesion>=41 && $edadProfesion<=65){
        return "Senior";
    }else{
        return "";
    }
}
$edadEmpleado = (int) readline("¿Cual es su edad?: ");
// Analizando edad del empleado para clasificación de rango
while (!clasificarEmpleado($edadEmpleado)){
    echo "Edad fuera del rango.\nIntente nuevamente.";
    $edadEmpleado = (int) readline("\n¿Cual es su edad?: ");
}
// Visualización de rango obtenido.
echo "Edad ingresada: " .$edadEmpleado;
echo "\nCategoria: " .clasificarEmpleado($edadEmpleado);