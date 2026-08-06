<?php
// Datos personales del estudiante
$nombreEstudiante = ucwords(readline("¿Cual es su nombre?: "));
$edadEstudiante = (int) readline("¿Cual es su edad?: ");
// Procesamiento de los datos ingresados
$validarEdad = $edadEstudiante >= 18 ? "Puede inscribirse directamente" : "Debe asistir acompañado por un acudiente";
// Proceso de validación del curso seleccionado
$cursosDisponibles = ["PHP", "Python", "JavaScript", "HTML", "CSS"];
echo "Estos son nuestros cursos disponibles: \n";
foreach ($cursosDisponibles as $curso){
    echo  $curso . "\n";
    }
    // Estado de inscripción del estudiante
    $eleccionCurso = strtoupper(readline("¿Cual curso desea tomar?: "));
    $estadoInscripcion = $eleccionCurso === "PHP" ? "Inscripción prioritaria" : "Inscripción normal";
    $categoriaNivel = strtoupper(readline("¿Que nivel desea tomar?: (B,I,A): "));
    $eleccionNivel = match($categoriaNivel){
        "B" => "Básico",
        "I" => "Intermedio",
        "A" => "Avanzado",
        default => "Nivel desconocido"
    };
echo " ======== RESUMEN DE LA INSCRIPCIÓN ======== \n";
echo "Nombre del estudiante: " . $nombreEstudiante . "\n";
echo "Edad del estudiante: " . $edadEstudiante . "\n";
echo "Estado de edad: " . $validarEdad . "\n";
echo "Curso seleccionado: " . $eleccionCurso . "\n";
echo "Nivel seleccionado: " . $eleccionNivel . "\n";
echo "Estado: " . $estadoInscripcion . "\n";
echo "=========================================== ";