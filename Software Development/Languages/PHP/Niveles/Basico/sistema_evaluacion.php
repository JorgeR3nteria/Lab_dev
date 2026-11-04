<?php
$nombreEstudiante = readline("¿Cual es su nombre?: ");
$notaEstudiante = (int) readline("Ingresar nota: ");

function evaluarNotas($notaEstudiante){
    return $notaEstudiante >=70;
}
if (evaluarNotas($notaEstudiante)){
    echo "Felicitaciones $nombreEstudiante, aprobaste el curso.";
} else{
    echo "Lo sentimos $nombreEstudiante, no aprobaste el curso.";
}
