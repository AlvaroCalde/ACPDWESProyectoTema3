<?php
/**
 * @author Álvaro Calderón Pérez
 * @since 02/12/2026
 * @description Ejercicio 18: Recorrer el array bidimensional del teatro utilizando funciones.
 */

define('FILAS', 20);
define('ASIENTOS', 15);

$aTeatro = [];
for ($fila = 1; $fila <= FILAS; $fila++) {
    for ($asiento = 1; $asiento <= ASIENTOS; $asiento++) {
        $aTeatro[$fila][$asiento] = null;
    }
}

$aTeatro[1][3]   = 'Álvaro';
$aTeatro[4][10]  = 'Lucía';
$aTeatro[9][7]   = 'Carlos';
$aTeatro[15][1]  = 'Elena';
$aTeatro[20][15] = 'Marcos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 18 · Teatro con funciones · Álvaro Calderón Pérez</title>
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
        </style>
</head>
<body>
    <nav>
        <h2>Ejercicio 18 · Teatro con funciones</h2>
    </nav>
    <main>
        <h3>1. Con funciones de puntero (reset, key, current, next)</h3>
        <ul>
            <?php
            reset($aTeatro);
            while (key($aTeatro) !== null) {
                $numFila = key($aTeatro);
                $aFila = current($aTeatro);

                reset($aFila);
                while (key($aFila) !== null) {
                    $numAsiento = key($aFila);
                    $persona = current($aFila);

                    if ($persona !== null) {
                        echo "<li>Fila {$numFila}, Asiento {$numAsiento}: <strong>" . htmlspecialchars($persona) . "</strong></li>";
                    }
                    next($aFila);
                }
                next($aTeatro);
            }
            ?>
        </ul>

        <h3>2. Con array_walk()</h3>
        <ul>
            <?php
            array_walk($aTeatro, function ($aFila, $numFila) {
                array_walk($aFila, function ($persona, $numAsiento) use ($numFila) {
                    if ($persona !== null) {
                        echo "<li>Fila {$numFila}, Asiento {$numAsiento}: <strong>" . htmlspecialchars($persona) . "</strong></li>";
                    }
                });
            });
            ?>
        </ul>
    </main>
    <footer>
        <div>
            <a href="../../ACPDWESProyectoDWES/indexProyectoDWES.php">Álvaro Calderón Pérez</a>
            <a href="../indexProyectoTema3.php"><img src="../webroot/images/casa_blanca.png" alt="home"></a>
        </div>
    </footer>
</body>
</html>

