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

// Procesar el cuestionario
$puntuacion = 0;
$total_preguntas = 10;
$respuestas_correctas = 0;

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // Pregunta 1 - Radio
    if($_POST['p1'] == 'madrid') $puntuacion += 10;
    
    // Pregunta 2 - Checkbox
    if(isset($_POST['p2_php']) && !isset($_POST['p2_java']) && !isset($_POST['p2_python']) && isset($_POST['p2_mysql'])) {
        $puntuacion += 10;
    }
    
    // Pregunta 3 - Texto
    if(strtolower(trim($_POST['p3'])) == 'php') $puntuacion += 10;
    
    // Pregunta 4 - Select
    if($_POST['p4'] == '1995') $puntuacion += 10;
    
    // Pregunta 5 - Radio
    if($_POST['p5'] == 'get') $puntuacion += 10;
    
    // Pregunta 6 - Checkbox
    $p6_correctas = isset($_POST['p6_html']) && isset($_POST['p6_css']) && isset($_POST['p6_js']) && !isset($_POST['p6_java']);
    if($p6_correctas) $puntuacion += 10;
    
    // Pregunta 7 - Texto
    if(strtolower(trim($_POST['p7'])) == 'laravel') $puntuacion += 10;
    
    // Pregunta 8 - Select
    if($_POST['p8'] == 'mysql') $puntuacion += 10;
    
    // Pregunta 9 - Radio
    if($_POST['p9'] == 'https') $puntuacion += 10;
    
    // Pregunta 10 - Checkbox
    $p10_correctas = isset($_POST['p10_sesiones']) && isset($_POST['p10_cookies']) && !isset($_POST['p10_archivos']) && !isset($_POST['p10_basedatos']);
    if($p10_correctas) $puntuacion += 10;
    
    $respuestas_correctas = $puntuacion / 10;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cuestionario - <?= $traducciones['titulo_web'] ?></title>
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
        .pregunta { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .opciones label { display: block; margin: 5px 0; }
        .resultado { 
            background: #f8f9fa; 
            padding: 20px; 
            border-radius: 5px; 
            margin: 20px 0;
            text-align: center;
        }
        .btn { 
            padding: 10px 20px; 
            background: #28a745; 
            color: white; 
            border: none; 
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .banderas { text-align: center; margin: 10px 0; }
        .banderas a { margin: 0 10px; text-decoration: none; }
        .bandera-img { width: 25px; height: 15px; border: 1px solid #ccc; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Cuestionario de ASIR</h1>
        <div class="menu">
            <a href="home.php">Inicio</a>
            <a href="logout.php"><?= $traducciones['salir'] ?></a>
        </div>
        <div class="banderas">
            <a href="?idioma=es"><img src="./img/bandera_es.png" class="bandera-img" alt="Español"></a>
            <a href="?idioma=en"><img src="./img/bandera_en.png" class="bandera-img" alt="English"></a>
        </div>
    </div>

    <div class="contenido">
        <h2>Cuestionario sobre Desarrollo Web y ASIR</h2>
        
        <?php if($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <div class="resultado">
                <h3>Resultados del Cuestionario</h3>
                <p><strong>Puntuación obtenida:</strong> <?= $puntuacion ?>/100 puntos</p>
                <p><strong>Respuestas correctas:</strong> <?= $respuestas_correctas ?>/10 preguntas</p>
                <p><strong>Porcentaje de acierto:</strong> <?= $puntuacion ?>%</p>
            </div>
        <?php endif; ?>

        <form method="POST">
            <!-- Pregunta 1 - Radio -->
            <div class="pregunta">
                <p><strong>1. ¿Cuál es la capital de España?</strong></p>
                <div class="opciones">
                    <label><input type="radio" name="p1" value="barcelona" required> Barcelona</label>
                    <label><input type="radio" name="p1" value="madrid"> Madrid</label>
                    <label><input type="radio" name="p1" value="valencia"> Valencia</label>
                    <label><input type="radio" name="p1" value="sevilla"> Sevilla</label>
                </div>
            </div>

            <!-- Pregunta 2 - Checkbox -->
            <div class="pregunta">
                <p><strong>2. ¿Qué tecnologías se utilizan en desarrollo web backend? (Selecciona las correctas)</strong></p>
                <div class="opciones">
                    <label><input type="checkbox" name="p2_php" value="php"> PHP</label>
                    <label><input type="checkbox" name="p2_java" value="java"> Java</label>
                    <label><input type="checkbox" name="p2_python" value="python"> Python</label>
                    <label><input type="checkbox" name="p2_mysql" value="mysql"> MySQL</label>
                </div>
            </div>

            <!-- Pregunta 3 - Texto -->
            <div class="pregunta">
                <p><strong>3. ¿Qué lenguaje de programación se ejecuta principalmente en el servidor?</strong></p>
                <input type="text" name="p3" required style="width: 100%; padding: 8px;">
            </div>

            <!-- Pregunta 4 - Select -->
            <div class="pregunta">
                <p><strong>4. ¿En qué año se creó PHP?</strong></p>
                <select name="p4" required style="width: 100%; padding: 8px;">
                    <option value="">Selecciona un año</option>
                    <option value="1990">1990</option>
                    <option value="1995">1995</option>
                    <option value="2000">2000</option>
                    <option value="2005">2005</option>
                </select>
            </div>

            <!-- Pregunta 5 - Radio -->
            <div class="pregunta">
                <p><strong>5. ¿Qué método HTTP se usa para solicitar datos?</strong></p>
                <div class="opciones">
                    <label><input type="radio" name="p5" value="post" required> POST</label>
                    <label><input type="radio" name="p5" value="get"> GET</label>
                    <label><input type="radio" name="p5" value="put"> PUT</label>
                    <label><input type="radio" name="p5" value="delete"> DELETE</label>
                </div>
            </div>

            <!-- Pregunta 6 - Checkbox -->
            <div class="pregunta">
                <p><strong>6. ¿Qué tecnologías son frontend? (Selecciona las correctas)</strong></p>
                <div class="opciones">
                    <label><input type="checkbox" name="p6_html" value="html"> HTML</label>
                    <label><input type="checkbox" name="p6_css" value="css"> CSS</label>
                    <label><input type="checkbox" name="p6_js" value="javascript"> JavaScript</label>
                    <label><input type="checkbox" name="p6_java" value="java"> Java</label>
                </div>
            </div>

            <!-- Pregunta 7 - Texto -->
            <div class="pregunta">
                <p><strong>7. ¿Qué framework de PHP es más popular?</strong></p>
                <input type="text" name="p7" required style="width: 100%; padding: 8px;">
            </div>

            <!-- Pregunta 8 - Select -->
            <div class="pregunta">
                <p><strong>8. ¿Qué sistema de base de datos usa PHP frecuentemente?</strong></p>
                <select name="p8" required style="width: 100%; padding: 8px;">
                    <option value="">Selecciona una opción</option>
                    <option value="mongodb">MongoDB</option>
                    <option value="mysql">MySQL</option>
                    <option value="oracle">Oracle</option>
                    <option value="sqlserver">SQL Server</option>
                </select>
            </div>

            <!-- Pregunta 9 - Radio -->
            <div class="pregunta">
                <p><strong>9. ¿Qué protocolo proporciona conexiones seguras?</strong></p>
                <div class="opciones">
                    <label><input type="radio" name="p9" value="http" required> HTTP</label>
                    <label><input type="radio" name="p9" value="https"> HTTPS</label>
                    <label><input type="radio" name="p9" value="ftp"> FTP</label>
                    <label><input type="radio" name="p9" value="smtp"> SMTP</label>
                </div>
            </div>

            <!-- Pregunta 10 - Checkbox -->
            <div class="pregunta">
                <p><strong>10. ¿Qué métodos se usan para mantener estado en PHP? (Selecciona las correctas)</strong></p>
                <div class="opciones">
                    <label><input type="checkbox" name="p10_sesiones" value="sesiones"> Sesiones</label>
                    <label><input type="checkbox" name="p10_cookies" value="cookies"> Cookies</label>
                    <label><input type="checkbox" name="p10_archivos" value="archivos"> Archivos de texto</label>
                    <label><input type="checkbox" name="p10_basedatos" value="basedatos"> Base de datos</label>
                </div>
            </div>

            <button type="submit" class="btn">Enviar Cuestionario</button>
        </form>
    </div>

    <div class="footer">
        <p>Levy</p>
        <p>2do ASIR - IAPWE</p>
        <a href="?modo=cambiar">🌓 TEMA</a>
    </div>
</body>
</html>