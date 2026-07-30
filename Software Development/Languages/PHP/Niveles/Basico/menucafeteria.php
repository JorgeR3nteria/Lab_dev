<?php
// Tabla de contenido del menu de una cafeteria 
echo "Menu Cafetería<br>";
echo "1- Café<br>";
echo "2- Chocolate<br>";
echo "3- Té<br>";
echo "4- Capuccino<br>";
// Elección del usuario
$opcion = readline("¿Que desea ordenar? ");
// Validando disponibilidad del producto
switch ($opcion){
    case 1:
        echo"Ordenaste café";
        break;
    case 2:
        echo"Ordenaste chocolate";
        break;
    case 3:
        echo"Ordenaste té";
        break;
    case 4:
        echo"Ordenaste capuccino";
        break;
    default:
        echo"Lo sentimos, esa bebida no esta disponible";
}