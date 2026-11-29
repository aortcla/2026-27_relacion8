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
        "TEXTO" => "personalizacion",
        "ENLACE" => "/aplicacion/personalizar/personalizar.php"
    ]
];

$colorfondo = "white";
$colortexto = "black";

if(isset($_COOKIE["cookieColorFondo"])){
    $colorfondo = $_COOKIE["cookieColorFondo"];
}

if(isset($_COOKIE["cookieColorTexto"])){
    $colortexto = $_COOKIE["cookieColorTexto"];
}


if(isset($_POST["guardar"])){

    $colorfondo = $_POST["fondo"];
    $colortexto = $_POST["texto"];
    
    setcookie("cookieColorFondo", $colorfondo, time()+60*60*24*2);
    setcookie("cookieColorTexto", $colortexto, time()+60*60*24*2);

}


//dibuja la plantilla de la vista
inicioCabecera("inicio");
cabecera($colorfondo, $colortexto);
finCabecera();
inicioCuerpo("INICIO PERSONALIZACION", $barra);
cuerpo($colorfondo, $colortexto);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera(string $colorfondo, string $colortexto)
{
?>
    <!--Esto va en el head-->
    <style>
        #documento {
            background-color: <?php echo $colorfondo ?>;
            color: <?php echo $colortexto ?>;
        }
    </style>
<?php
}

//vista
function cuerpo(string $colorfondo, string $colortexto)
{
?>
    <form action="#" method="post">
        <h3>Color de Fondo: </h3>
        <select name="fondo">
            <?php foreach (COLORESFONDO as $color => $valor) { ?>
                <option value="<?php echo $valor; ?>" <?php if ($valor == $colorfondo) echo "selected"; ?>>
                    <?php echo $color; ?>
                </option>
            <?php } ?>
        </select>

        <h3>Color de Texto: </h3>
        <select name="texto">
            <?php foreach (COLORESTEXTO as $color => $valor) { ?>
                <option value="<?php echo $valor; ?>" <?php if ($valor == $colortexto) echo "selected"; ?>>
                    <?php echo $color; ?>
                </option>
            <?php } ?>
        </select>
        <br>
        <input type="submit" name="guardar">
    </form>
<?php
}