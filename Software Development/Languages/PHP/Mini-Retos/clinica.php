<!-- Mini reto 
Hola Jorge.
Soy Andrea, coordinadora de una clínica.
Necesitamos un programa muy sencillo para la recepción.
Cuando llegue un paciente, la recepcionista debe ingresar:
Nombre del paciente.
Edad.
Si viene acompañado (sí/no).
El sistema debe permitir el ingreso únicamente cuando:
El paciente tiene 18 años o más.
Y además viene acompañado.
Si ambas condiciones se cumplen, mostrar:
Ingreso autorizado.
En caso contrario:
Debe dirigirse al área de información. -->
<?php
// Datos basicos para el ingreso de paciente
$nombrePaciente = readline("¿Cual es su nombre? ");
$edadPaciente = readline("¿Cual es su edad? ");
$acompanamiento = readline("¿Viene acompañado? (sí/no): ");
// Datos del acompañante
$nombreAcompanante = readline("¿Cual es su nombre? ");
if ($edadPaciente >= 18 && $acompanamiento == "sí"){
    echo "Ingreso autorizado a $nombrePaciente.";
}else{
    echo "Lo sentimos Sr@ $nombreAcompanante, debe de dirigirse al área de información con $nombrePaciente y diligenciar el formulario de acceso";
}