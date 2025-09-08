<?php

require_once 'LibreriaPDO.php'; // Incluimos la librería 

$db = new DB("equipo"); // Instanciamos la base de datos
$id = $_POST['id']; // Obtenemos el Id
$consulta = "DELETE FROM equipos WHERE Id = ?"; // Escribimos la consulta
$db->ConsultaSimple($consulta, [$id]); // Realizamos la consulta y asociamos el valor de $id que antes no hemos hecho

?>