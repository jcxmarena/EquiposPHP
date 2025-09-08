<?php

require_once 'LibreriaPDO.php';

$db = new DB("equipo");

// Recogemos los datos del formulario
$id = $_POST['id'];
$nombre = $_POST['nombre'];
$fechaFund = strtotime($_POST['fechaFund']); // Convertimos la cadena de texto en un timestamp que es lo que había en el archivo SQL
$presupuesto = $_POST['presupuesto'];
$puesto = $_POST['puesto'];

$logo = ''; //En un principio el logo estará vacío
// Se verifica si si se ha subido un archivo en el input logo sin problemas. UPLOAD_ERR_OK hace referencia a que la subida fue exitosa
if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
    $logoTmp = $_FILES['logo']['tmp_name']; // Aquí se obtiene la ruta del archivo temporal donde está guardado mientras dura la ejecución del script
    $logoData = file_get_contents($logoTmp); //Se guarda el contenido como cadena binaria
    $logo = base64_encode($logoData); // Convertimos la imagen a base64
}

$sql = "INSERT INTO equipos (Id, Nombre, FechaFund, Presupuesto, Puesto, Logo) VALUES (?, ?, ?, ?, ?, ?)";
$db->ConsultaSimple($sql, [$id, $nombre, $fechaFund, $presupuesto, $puesto, $logo]);


?>