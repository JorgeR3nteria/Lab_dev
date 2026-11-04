<?php
function validarNota(float $nota):bool{
    return $nota>=0 && $nota<=100;
}
function clasificarNota(float $nota):string{
    if ($nota >= 90){
        return "Excelente";
    } else if ($nota >=70){
        return "Aprobado";
    } else{
        return "No aprobado";
    }
}
// Información registro de notas del estudiante
$nombreEstudiante = readline("¿Ingrese nombre del estudiante?: ");
$notaEstudiante = (float) readline("Ingrese nota: ");
// Procesamiento notas del estudiante
while (!validarNota($notaEstudiante)){
    echo "Nota invalida. Intente nuevamente";
    echo "Ingrese notas de 0 hasta 100";
    $notaEstudiante = (float) readline("Ingrese nota: ");
}
// Resumen de notas estudiantil
echo "Estudiante: " . $nombreEstudiante;
echo "\nNota obtenida: " . $notaEstudiante;
echo "\nClasificación obtenida: " .clasificarNota($notaEstudiante);