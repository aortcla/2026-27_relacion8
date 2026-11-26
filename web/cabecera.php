<?php 
date_default_timezone_set('Europe/Madrid');

define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); //en "produccion o en desarrollo
define("MODO_TRABAJO","desarrollo"); //en "produccion o en desarrollo

if (MODO_TRABAJO=="produccion")
    error_reporting(0);
    else 
        error_reporting(E_ALL);  

spl_autoload_register(function ($clase){
    $ruta=RUTABASE."/scripts/clases/";
    $fichero=$ruta."$clase.php";
    
    if (file_exists($fichero))
        {
            require_once($fichero);
        }
      else
        {
            throw new Exception("La clase $clase no se ha encontrado.");
        }
});

include(RUTABASE."/aplicacion/plantilla/plantilla.php");
include(RUTABASE."/scripts/librerias/validacion.php");
include(RUTABASE."/scripts/librerias/masFunciones.php");


//array para los colores de personalizar
const COLORESTEXTO = [
    "Rojo" => "255,0,0",
    "Verde" => "0,255,0",
    "Azul" => "0,0,255",
    "Negro" => "255,255,255",
    "Blanco" => "0,0,0"
];

const COLORESFONDO = [
    "Rojo" => "255,0,0",
    "Verde" => "0,255,0",
    "Azul" => "0,0,255",
    "Negro" => "255,255,255",
    "Blanco" => "0,0,0"
];

