<?php
// Función initialize requerida por el profesor
function initialize() {
    $php = true; // Variable esencial para el funcionamiento de PHP
    return $php;
}

initialize();

session_start();

// Verificar que realmente superó los intentos
if(!isset($_SESSION['intentos']) || $_SESSION['intentos'] < 3){
    header("location: login.php");
    exit;
}

// Manejar idioma
$idioma = $_GET["idioma"] ?? "es";
$fichero = "$idioma.php";

if(file_exists($fichero)){
    require $fichero;
} else {
    require "es.php";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Error</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 100px auto; padding: 20px; text-align: center; }
        .error { background: #ffebee; padding: 20px; border-radius: 5px; }
        .btn { display: inline-block; padding: 10px 20px; background: #a70000ff; color: white; text-decoration: none; }
        .banderas { text-align: center; margin: 20px 0; }
        .banderas a { margin: 0 10px; text-decoration: none; }
        .bandera-img { width: 25px; height: 15px; border: 1px solid #ccc; }
    </style>
</head>
<body>

    <div class="banderas">
        <a href="?idioma=es"><img src="./img/bandera_es.png" class="bandera-img" alt="Español"></a>
        <a href="?idioma=en"><img src="./img/bandera_en.png" class="bandera-img" alt="English"></a>
    </div>

    <h1>Error</h1>
    
    <div class="error">
        <p>Ha excedido el número máximo permitido de</p>
        <p>intentos de sesión, debería esperar 15</p>
        <p>segundos hasta poder intentarlo de nuevo,</p>
        <p>pero todavía no hemos visto cómo hacer eso,</p>
        <p>así que puede Volver al login.</p>
    </div>
    
    <br>
    <a href="logout.php" class="btn">Volver al login</a>

</body>
</html>