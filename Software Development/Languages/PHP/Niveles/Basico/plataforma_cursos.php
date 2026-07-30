<?php
// Ingreso de notas del estudiante
$nombreEstudiante = readline("Ingrese el nombre del estudiante: ");
$notaFinal = readline("Ingresa la nota del estudiante: ");

// Clasificación del estado de notas
if ($notaFinal >= 90){
    echo "Felicitaciones $nombreEstudiante, obtuviste un excelente resultado";
} else if($notaFinal >=70){
    echo "Felicidades $nombreEstudiante, aprobaste el curso";
} else{
    echo "Lo sentimos $nombreEstudiante, Obtuviste una baja calificación y no apruebas el curso";
}