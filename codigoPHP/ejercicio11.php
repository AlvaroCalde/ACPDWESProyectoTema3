<?php
/**
 * @author Álvaro Calderón Pérez
 * @since 02/12/2026
 * @description Ejercicio 11: Mostrar el documento PHPDoc generado con phpDocumentor.
 */

// Ruta relativa al archivo principal de la documentación generada por phpDocumentor
$rutaPhpDoc = '../doc/phpdoc/index.html';

// Comprueba si el archivo de documentación existe en el servidor antes de intentar mostrarlo
$existeDoc = file_exists($rutaPhpDoc);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 11 · PHPDoc · Álvaro Calderón Pérez</title>
    <style>
        *{
                margin: 0 auto;
                padding: 0 auto;
            }

            nav{
                background-color: black; 
                color: white;
            }
            
            span{
                color: red;
            }

            .ejercicio{
                margin-top: 10px;
                margin-bottom: 10px;
                width: 750px;
                border: 1px solid black;
                border-radius: 10px;

                p{
                    font-weight: bold;
                }
            }

            footer{
                background-color: black;
                text-align: center;
                align-content: center;
                height: 50px;;
                color: white;
                margin-top: 20%;

                & div a{
                    color: white;
                   text-decoration: none; 
                }
            }
            footer a img{
                width: 40px;
            }
        .visor-phpdoc {
            width: 95%;
            height: 75vh;
            border: 1px solid #ccc;
            margin-top: 15px;
            background: white;
        }
    </style>
</head>
<body>
    <!-- Barra de navegación superior -->
    <nav>
        <h2>Ejercicio 11 · Documentación PHPDoc</h2>
    </nav>

    <main>
        <?php if ($existeDoc): ?>
            <!-- Si la documentación existe, ofrece un enlace para abrirla en pestaña nueva -->
            <p>
                <a href="<?php echo htmlspecialchars($rutaPhpDoc); ?>" target="_blank">
                    Abrir documentación PHPDoc en una pestaña nueva
                </a>
            </p>
            <!-- Incrusta la documentación PHPDoc directamente en la página mediante un iframe -->
            <iframe class="visor-phpdoc" src="<?php echo htmlspecialchars($rutaPhpDoc); ?>" title="Documentación PHPDoc"></iframe>
        <?php else: ?>
            <!-- Si no se encuentra el archivo, muestra un aviso indicando la ruta esperada -->
            <p style="color: red;">
                No se ha encontrado la documentación en <code><?php echo htmlspecialchars($rutaPhpDoc); ?></code>.
                Genera primero el PHPDoc ejecutando phpDocumentor.
            </p>
        <?php endif; ?>
    </main>

    <!-- Pie de página con autoría y enlace de retorno al índice -->
    <footer>
        <div>
            <a href="../../ACPDWESProyectoDWES/indexProyectoDWES.php">Álvaro Calderón Pérez</a>
            <a href="../indexProyectoTema3.php"><img src="../webroot/images/casa_blanca.png" alt="home"></a>
        </div>
    </footer>
</body>
</html>

