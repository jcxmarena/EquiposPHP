<?php

require_once 'LibreriaPDO.php';

$db = new DB("equipo");

// Recogemos los datos del formulario
$id = $_POST['id'];
$logo = '';

// Basicamente repetimos lo que tenemos en el apartado de agregar.php
if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
    $logoTmp = $_FILES['logo']['tmp_name'];
    $logoData = file_get_contents($logoTmp);
    $logo = base64_encode($logoData);
}

$sql = "UPDATE equipos SET Logo = ? WHERE Id = ?";
$db->ConsultaSimple($sql, [$logo, $id]);

?>