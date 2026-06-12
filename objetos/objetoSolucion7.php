<?php
    require_once("../clases/Solucion7.php");

    $solucion7 = new Solucion7();

    $solucion7->setTexto($_POST["txt_texto"]);
    $solucion7->mostrarCaracteres();

?>