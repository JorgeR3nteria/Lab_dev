<?php 
// Sistema bibliotecario para prestamos de libros
$esEstudiante = true;
$esProfesor = false;
// Verificación de permisos para la prestación de libros
if ($esEstudiante || $esProfesor){
    echo "Puede solicitar libros.";
}else{
    echo "No tiene acceso al prestamo.";
}