<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
//Comprobacion del usuario
if(!$acceso->hayUsuario())
{
    $_SESSION["request"] = $_SERVER["REQUEST_URI"];
    header("Location: /aplicacion/acceso/login.php");
    exit();
}

$barra = [
    [
        "TEXTO" => "inicio",
        "ENLACE" => "/index.php"
    ],
    [
        "TEXTO" => "inicio personalizacion",
        "ENLACE" => "/aplicacion/personalizar/index.php"
    ]
];

$visitas = 1;


if(isset($_COOKIE["veces"])){
    $visitas = ++$_COOKIE["veces"];
    setcookie("veces", $visitas, time()+60*60*24*2);
}else{
    setcookie("veces", $visitas, time()+60*60*24*2);
}

//dibuja la plantilla de la vista
inicioCabecera("inicio");
cabecera();
finCabecera();
inicioCuerpo("INICIO PERSONALIZACION", $barra);
cuerpo($visitas);  //llamo a la vista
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
function cuerpo(int $visitas)
{
?>

<?php

    echo "<h1>Veces que el usuario ha visitado la pagina: $visitas</h1>";


}