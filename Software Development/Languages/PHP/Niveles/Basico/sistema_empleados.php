<?php
// Datos basicos para el registro de empleados 
$nombreEmpleado = strtolower (readline("¿Cual es el nombre del trabajador?: "));
$edadEmpleado = (int) readline("¿Cual es la edad del trabajador?: ");
$salarioEmpleado = (float) readline("Ingrese salario: ");
$areasDisponibles = ["Tecnología", "Recursos Humanos", "finanzas", "marketing"];
echo "Estas son nuestras áreas: \n";
foreach ($areasDisponibles as $areas){
    echo $areas;
}
$seleccionArea = readline("Seleccione el área: ");
// Validaciones de los datos ingresados 
function validarEdad(int $edad):bool{
    return $edad>=18 && $edad<=65;
}
function validarSalario (float $salario):bool{
    return $salario>=1000000 && $salario<=20000000;
}
function validarArea (String $area, array $areasDisponibles):bool{
    return in_array($area, $areasDisponibles, true);
}

while (validarEdad($edadEmpleado)){
    echo "Edad invalida.";
    $edadEmpleado = (int) readline("Ingrese nuevamente la edad: ");
}
while (!validarArea($seleccionArea, $areasDisponibles)){
    echo "Área no encontrada.";
    $seleccionArea = readline("Ingresa nuevamente el área: ");
}
while (!validarSalario($salarioEmpleado)){
    echo "Salario no permitido.";
    $salarioEmpleado = (float) readline("Ingrese nuevamente el salario: ");
}
// Clasificación de los datos ingresados
