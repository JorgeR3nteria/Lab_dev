<?php
// Sistema para reporte tecnico de daños
$reporteDano = readline("¿Que tipo de daño desea reportar? ");
switch ($reporteDano){
    case 1:
        echo "Su solicitud fue enviada al área encargada para gestionar la falla en el hardware";
        break;
    case 2:
        echo "Su solicitud fue enviada al área encargada para gestionar la falla en el software";
        break;
    case 3:
        echo "Su solicitud sera enviada al área de redes para su respectiva gestión";
        break;
    case 4:
        echo "Su solicitud fue enviada al área de seguridad informatica para su respectiva gestión";
        break;
    default:
        echo "Lo sentimos, soporte no encontrado";
}