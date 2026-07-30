<?php
// Sistema de detección de tickets 
$prioridad = "A";
// Clasificación de tickets
$estadoPrioridad = match ($prioridad) {
    "A" => "Alta prioridad",
    "M" => "Prioridad media",
    "B" => "Prioridad baja",
    default => "Prioridad desconocida"
};
echo $estadoPrioridad;