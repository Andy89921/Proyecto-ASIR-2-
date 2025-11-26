<?php
// Función initialize requerida por el profesor
function initialize() {
    $php = true; // Variable esencial para el funcionamiento de PHP
    return $php;
}

initialize();

session_start();

if(!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true){
    header("location: login.php");
    exit;
};

// Manejo del tema
if (isset($_GET["modo"])){ 
    if (!isset($_SESSION["modo"])){ 
        $_SESSION["modo"] = "oscuro"; 
    } else { 
        if ($_SESSION["modo"] == "claro") { 
            $_SESSION["modo"] = "oscuro";
        } else {
            $_SESSION["modo"] = "claro";
        } 
    } 
} 

$modo = $_SESSION["modo"] ?? "claro"; 
$css = "$modo.css"; 

// Manejo de idioma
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
    <title><?= $traducciones['titulo_web'] ?></title>
    <link rel="stylesheet" href="<?= $css ?>">
    <style>
        body { font-family: Arial; max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { background: #a70000ff; color: white; padding: 15px; text-align: center; }
        .menu { margin: 10px 0; }
        .menu a { color: white; margin: 0 10px; text-decoration: none; }
        .contenido { padding: 20px; }
        .footer { 
            text-align: center; 
            color: #666666;
            margin-top: 40px;
            padding: 20px;
            border-top: 1px solid #ccc;
        }
        .acordeon { 
            margin: 20px 0; 
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .acordeon-titulo {
            background: #f8f9fa;
            padding: 15px;
            margin: 0;
            cursor: pointer;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }
        .acordeon-titulo:hover {
            background: #e9ecef;
        }
        .acordeon-contenido {
            padding: 15px;
            display: none;
            background: white;
        }
        .acordeon-contenido.mostrar {
            display: block;
        }
        .banderas { text-align: center; margin: 10px 0; }
        .banderas a { margin: 0 10px; text-decoration: none; }
        .bandera-img { width: 25px; height: 15px; border: 0px solid #ccc; }
    </style>
</head>
<body>

    <div class="header">
        <h1><?= $traducciones['titulo_web'] ?></h1>
        <div class="menu">
            <a href="cuestionario.php"><?= $traducciones['cuestionario'] ?></a>
            <a href="logout.php"><?= $traducciones['salir'] ?></a>
        </div>
        <div class="banderas">
            <a href="?idioma=es"><img src="img/bandera_es.png" class="bandera-img" alt="Español"></a>
            <a href="?idioma=en"><img src="img/bandera_en.png" class="bandera-img" alt="English"></a>
        </div>
    </div>

    <div class="contenido">
        <h2><?= $traducciones['bienvenido'] ?></h2>
        
        <!-- Acordeón H2 -->
        <div class="acordeon">
            <h3 class="acordeon-titulo" onclick="toggleAcordeon(this)"><?= $traducciones['sobre_equipo'] ?></h3>
            <div class="acordeon-contenido">
                <p><?= $traducciones['equipo_descripcion'] ?></p>
                <ul>
                    <li><strong>Levy:</strong> <?= $traducciones['levy_rol'] ?></li>
                </ul>
            </div>
        </div>

        <!-- Acordeón H2 -->
        <div class="acordeon">
            <h3 class="acordeon-titulo" onclick="toggleAcordeon(this)"><?= $traducciones['nuestro_proyecto'] ?></h3>
            <div class="acordeon-contenido">
                <p><?= $traducciones['proyecto_descripcion'] ?></p>
                <p><?= $traducciones['tecnologias'] ?></p>
            </div>
        </div>

        <!-- Acordeón H3 -->
        <div class="acordeon">
            <h3 class="acordeon-titulo" onclick="toggleAcordeon(this)"><?= $traducciones['experiencia'] ?></h3>
            <div class="acordeon-contenido">
                <p><?= $traducciones['experiencia_descripcion'] ?></p>
            </div>
        </div>

        <!-- Acordeón H3 -->
        <div class="acordeon">
            <h3 class="acordeon-titulo" onclick="toggleAcordeon(this)"><?= $traducciones['contacto'] ?></h3>
            <div class="acordeon-contenido">
                <p><?= $traducciones['contacto_descripcion'] ?></p>
                <p><strong>Email:</strong> <?= $traducciones['email_equipo'] ?></p>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Levy</p>
        <p>2do ASIR - IAPWE</p>
        <a href="?modo=cambiar">TEMA</a>
    </div>

    <script>
        function toggleAcordeon(elemento) {
            const contenido = elemento.nextElementSibling;
            contenido.classList.toggle('mostrar');
        }
    </script>
</body>
</html>