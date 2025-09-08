<?php

require_once 'LibreriaPDO.php';  //Incluimos la libreria para hacer consultas

$db = new DB("equipo");      //Instanciamos en esa BBDD

$db->ConsultaDatos("SELECT * FROM equipos");  //Listamos todos los equipos

$equipos = array();  //Creamos un array para guardar todos los equipos

foreach($db->filas as $fila)
{
    $fila['FechaFund']=date("d/m/Y", $fila['FechaFund']); //Convertimos la fecha de formato Epoch a formato legible

    $equipos[]=$fila;  //Insertamos la fila de ese equipo
}


header('Content-Type: application/json');     //Indicamos que la salida de pantalla va a mostrar información en formato JSON

echo json_encode($equipos);  //Codificamos el array Php a datos Json

?>
