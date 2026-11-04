<?php
// Sistema de inscripción educativa 
$cursosDisponibles = ["PHP", "Python", "JavaScript", "HTML", "CSS"];
$nivelesDisponibles = ["B", "I", "A"];
echo "Nuestros cursos disponibles son: \n";
foreach ($cursosDisponibles as $curso){
    echo $curso ."\n";
}
$seleccionCurso = strtoupper(readline("¿Qué curso desea tomar?: "));
while (!in_array($seleccionCurso, $cursosDisponibles, true)){
    echo "Curso no disponible. Intente nuevamente. \n";
    $seleccionCurso = strtoupper(readline("¿Qué curso desea tomar?: "));
}
$nivelCurso = strtoupper(readline("¿Que nivel desea tomar?(B, I, A): "));
while (!in_array($nivelCurso, $nivelesDisponibles, true)){
    echo "Nivel invalido. Intente nuevamente. \n";
    $nivelCurso = strtoupper(readline("¿Que nivel desea tomar?(B, I, A): "));
}
$nivelDificultad = match($nivelCurso) {
    "B" => "Básico",
    "I" => "Intermedio",
    "A" => "Avanzado",
};
echo " ======== INSCRIPCIÓN AL CURSO ======== \n";
echo "Curso seleccionado: " . $seleccionCurso . "\n";
echo "Nivel seleccionado: " . $nivelDificultad . "\n";
echo "======================================= ";