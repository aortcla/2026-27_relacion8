<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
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


//dibuja la plantilla de la vista
inicioCabecera("inicio");
cabecera();
finCabecera();
inicioCuerpo("INICIO PERSONALIZACION", $barra);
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

    <form action="#" method="$_POST">
        <h3>Color de Fondo: </h3>
        <select name="">
                <?php
                    foreach (COLORESFONDO as $color => $valor) {
                        ?> <option> <?php echo $color; ?> </option> <?php
                    }
                ?>
        </select>

        <h3>Color de Texto: </h3>
        <select name="">
                <?php
                    foreach (COLORESTEXTO as $color => $valor) {
                        ?> <option> <?php echo $color; ?> </option> <?php
                    }
                ?>
        <br>
        <input type="submit" name="guardar">
        </select>
    </form>
<?php


}