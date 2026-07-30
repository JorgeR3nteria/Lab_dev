<?php
// Sistema de consulta de consultorio hospitalario
$nombrePaciente = readline("¿Cual es su nombre? ");
$codigoConsultorio = (int) readline("Digite el codigo del consultorio: ");
// Validación de codigo ingresado
$consultorio = match ($codigoConsultorio){
    101 => "Medicina General",
    102 => "Pediatría",
    103 => "Cardiología",
    104 => "Radiología",
    default => "Consultorio no encontrado"
};
// Informe general 
echo "RESUMEN<br>";
echo "Nombre Paciente: $nombrePaciente<br>";
echo "Codigo Consultorio: $codigoConsultorio<br>";
echo "Área asignada: $consultorio";