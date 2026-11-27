<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
$barra = [
    [
        "TEXTO" => "inicio",
        "ENLACE" => "/index.php"
    ],
    [
        "TEXTO" => "Ver Texto",
        "ENLACE" => "/aplicacion/texto/verTexto.php"
    ]
];




//dibuja la plantilla de la vista
inicioCabecera("inicio");
cabecera();
finCabecera();
inicioCuerpo("VER TEXTOS", $barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera()
{
?>
    <!--Esto va en el head-->
<?php
}

//vista
function cuerpo()
{
?>

<?php

}