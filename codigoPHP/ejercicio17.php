<?php
/**
 * @author Álvaro Calderón Pérez
 * @since 02/12/2026
 * @description Ejercicio 17: Array bidimensional de un teatro (20x15) recorrido con foreach, for y while.
 */

// Constantes que definen el número total de filas y asientos por fila
define('FILAS', 20);
define('ASIENTOS', 15);

// Inicializamos todos los asientos del array bidimensional vacíos (null)
$aTeatro = [];
for ($fila = 1; $fila <= FILAS; $fila++) {
    for ($asiento = 1; $asiento <= ASIENTOS; $asiento++) {
        $aTeatro[$fila][$asiento] = null;
    }
}

// Ocupamos únicamente 5 asientos con nombres de espectadores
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
    <title>Ejercicio 17 · Teatro · Álvaro Calderón Pérez</title>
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
        <h2>Ejercicio 17 · Teatro (foreach, for, while)</h2>
    </nav>

    <main>
        <!-- Primer método: recorrido con bucles foreach anidados -->
        <h3>1. Recorrido con foreach()</h3>
        <ul>
            <?php
            // Recorre cada fila obteniendo su número ($numFila) y su array de asientos ($aFila)
            foreach ($aTeatro as $numFila => $aFila) {
                // Recorre cada asiento de la fila obteniendo su número y el ocupante
                foreach ($aFila as $numAsiento => $persona) {
                    // Muestra el elemento de lista solo si el asiento está ocupado
                    if ($persona !== null) {
                        echo "<li>Fila {$numFila}, Asiento {$numAsiento}: <strong>" . htmlspecialchars($persona) . "</strong></li>";
                    }
                }
            }
            ?>
        </ul>

        <!-- Segundo método: recorrido con bucles for anidados usando índices numéricos -->
        <h3>2. Recorrido con for()</h3>
        <ul>
            <?php
            // Itera desde la fila 1 hasta el total de FILAS
            for ($fila = 1; $fila <= FILAS; $fila++) {
                // Itera desde el asiento 1 hasta el total de ASIENTOS
                for ($asiento = 1; $asiento <= ASIENTOS; $asiento++) {
                    // Comprueba directamente la posición [$fila][$asiento]
                    if ($aTeatro[$fila][$asiento] !== null) {
                        echo "<li>Fila {$fila}, Asiento {$asiento}: <strong>" . htmlspecialchars($aTeatro[$fila][$asiento]) . "</strong></li>";
                    }
                }
            }
            ?>
        </ul>

        <!-- Tercer método: recorrido con bucles while anidados y contadores manuales -->
        <h3>3. Recorrido con while()</h3>
        <ul>
            <?php
            // Inicializa el contador de filas
            $fila = 1;
            while ($fila <= FILAS) {
                // Reinicia el contador de asientos al empezar cada fila
                $asiento = 1;
                while ($asiento <= ASIENTOS) {
                    // Muestra el asiento si contiene una persona
                    if ($aTeatro[$fila][$asiento] !== null) {
                        echo "<li>Fila {$fila}, Asiento {$asiento}: <strong>" . htmlspecialchars($aTeatro[$fila][$asiento]) . "</strong></li>";
                    }
                    // Incrementa el contador de asiento
                    $asiento++;
                }
                // Incrementa el contador de fila
                $fila++;
            }
            ?>
        </ul>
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

