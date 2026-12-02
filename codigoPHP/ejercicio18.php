<?php
/**
 * @author Álvaro Calderón Pérez
 * @since 02/12/2026
 * @description Ejercicio 18: Recorrer el array bidimensional del teatro utilizando funciones.
 */

// Constantes que definen las dimensiones del teatro
define('FILAS', 20);
define('ASIENTOS', 15);

// Inicialización del array bidimensional del teatro con todos los asientos vacíos (null)
$aTeatro = [];
for ($fila = 1; $fila <= FILAS; $fila++) {
    for ($asiento = 1; $asiento <= ASIENTOS; $asiento++) {
        $aTeatro[$fila][$asiento] = null;
    }
}

// Asignación de algunos espectadores en filas y asientos específicos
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
    <!-- Barra de navegación superior -->
    <nav>
        <h2>Ejercicio 18 · Teatro con funciones</h2>
    </nav>

    <main>
        <!-- Primer método: recorrido manual manipulando el puntero interno de los arrays -->
        <h3>1. Con funciones de puntero (reset, key, current, next)</h3>
        <ul>
            <?php
            // Sitúa el puntero interno al principio del array principal (filas)
            reset($aTeatro);
            while (key($aTeatro) !== null) {
                $numFila = key($aTeatro);     // Obtiene el número de fila actual
                $aFila = current($aTeatro);   // Obtiene el array de asientos de esa fila

                // Sitúa el puntero interno al principio de la fila actual (asientos)
                reset($aFila);
                while (key($aFila) !== null) {
                    $numAsiento = key($aFila);    // Obtiene el número de asiento actual
                    $persona = current($aFila);   // Obtiene el ocupante (o null si está libre)

                    // Muestra el asiento solo si está ocupado
                    if ($persona !== null) {
                        echo "<li>Fila {$numFila}, Asiento {$numAsiento}: <strong>" . htmlspecialchars($persona) . "</strong></li>";
                    }
                    // Avanza al siguiente asiento
                    next($aFila);
                }
                // Avanza a la siguiente fila
                next($aTeatro);
            }
            ?>
        </ul>

        <!-- Segundo método: recorrido funcional anidado con array_walk() -->
        <h3>2. Con array_walk()</h3>
        <ul>
            <?php
            // Recorre cada fila del teatro
            array_walk($aTeatro, function ($aFila, $numFila) {
                // Recorre cada asiento de la fila; 'use ($numFila)' permite acceder a la variable externa
                array_walk($aFila, function ($persona, $numAsiento) use ($numFila) {
                    // Muestra el asiento solo si está ocupado
                    if ($persona !== null) {
                        echo "<li>Fila {$numFila}, Asiento {$numAsiento}: <strong>" . htmlspecialchars($persona) . "</strong></li>";
                    }
                });
            });
            ?>
        </ul>
    </main>

    <!-- Pie de página con enlaces al proyecto y al índice del tema -->
    <footer>
        <div>
            <a href="../../ACPDWESProyectoDWES/indexProyectoDWES.php">Álvaro Calderón Pérez</a>
            <a href="../indexProyectoTema3.php"><img src="../webroot/images/casa_blanca.png" alt="home"></a>
        </div>
    </footer>
</body>
</html>

