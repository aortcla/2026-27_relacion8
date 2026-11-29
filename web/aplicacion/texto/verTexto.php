<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

//controlador

// Comprobacion del usuario
if(!$acceso->hayUsuario())
{
    $_SESSION["request"] = $_SERVER["REQUEST_URI"];
    header("Location: /aplicacion/acceso/login.php");
    exit();
}

$barra = [
    [
        "TEXTO" => "Inicio",
        "ENLACE" => "/index.php"
    ],
    [
        "TEXTO" => "Ver Textos",
        "ENLACE" => "/aplicacion/texto/verTextos.php"
    ]
];

$errores = [];

//1. recojo los textos de la sesión
$textos = $_SESSION["textos"] ?? [];

//2. registrar un texto
if (isset($_POST["registrar"])) {
    $texto = trim($_POST["inTexto"] ?? "");

    if ($texto === "") {
        $errores["texto"][] = "No se puede insertar un texto vacío";
    }

    if (!$errores) {
        $textos[] = new RegistroTexto($texto);
        $_SESSION["textos"] = $textos;
    }
}

//3. limpiar los textos (solo se vacía esa clave, no se destruye la sesión)
if (isset($_POST["limpiar"])) {
    $textos = [];
    $_SESSION["textos"] = $textos;
}

//dibuja la plantilla de la vista
inicioCabecera("VER TEXTOS");
cabecera();
finCabecera();
inicioCuerpo("VER TEXTOS", $barra);
cuerpo($textos, $errores);
finCuerpo();

// **********************************************************

//vista
function cabecera()
{
}

//vista
function cuerpo(array $textos, array $errores)
{
    if ($errores) {
        echo "<div class='error'>";
        foreach ($errores as $lista) {
            foreach ($lista as $error) {
                echo $error. "<br>" . PHP_EOL;
            }
        }
        echo "</div>";
    }
?>
    <form action="" method="post">
        <h2>Editor de textos</h2>
        <input type="text" name="inTexto" placeholder="Introduce un texto...">
        <input type="submit" name="registrar" value="Registrar">
        <input type="submit" name="limpiar" value="Limpiar">

        <hr>
        <textarea name="area" readonly rows="10" cols="60"><?php
            foreach ($textos as $value) {
                echo htmlspecialchars($value).PHP_EOL;
            }
        ?></textarea>
    </form>
<?php
}