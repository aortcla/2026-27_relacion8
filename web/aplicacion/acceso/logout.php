<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

$acceso->quitarRegistroUsuario();

header("Location: /aplicacion/acceso/login.php");  