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
            $ruta=RUTABASE."/aplicacion/clases/";
            $fichero=$ruta."$clase.php";
            
            if (file_exists($fichero))
            {
                require_once($fichero);
            }else{
                throw new Exception("La clase $clase no se ha encontrado.");
            }
        }
});

include(RUTABASE."/aplicacion/plantilla/plantilla.php");
include(RUTABASE."/scripts/librerias/validacion.php");
include(RUTABASE."/scripts/librerias/masFunciones.php");


//array para los colores de personalizar
const COLORESTEXTO = [
    "Rojo" => "red",
    "Verde" => "green",
    "Azul" => "blue",
    "Negro" => "black",
    "Blanco" => "white"
];

const COLORESFONDO = [
    "Rojo" => "red",
    "Verde" => "green",
    "Azul" => "blue",
    "Negro" => "black",
    "Blanco" => "white"
];

session_start();

$acl = new ACLArray();
$acceso = new Acceso();

$acl->anadirRole("usuario", [1=>false]);
$acl->anadirUsuario("Angel Ortiz Claros", "aortcla", "1234", $acl->getCodRole("usuario"));
