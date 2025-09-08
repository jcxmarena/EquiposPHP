<?php

require_once 'LibreriaPDO.php';

$db = new DB("equipo");

// Recogemos los datos del formulario
$id = $_POST['id'];
$puesto = $_POST['puesto'];

$sql = "UPDATE equipos SET Puesto = ? WHERE Id = ?";
$db->ConsultaSimple($sql, [$puesto, $id]);

?>