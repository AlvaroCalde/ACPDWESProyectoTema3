<?php
/**
 * @author Álvaro Calderón Pérez
 * @since 02/12/2026
 * @description Ejercicio 16: Recorrer el array de sueldos semanales utilizando funciones.
 */

$aSueldoSemanal = [
    'Lunes'     => 60.50,
    'Martes'    => 75.00,
    'Miércoles' => 80.25,
    'Jueves'    => 65.00,
    'Viernes'   => 90.00,
    'Sábado'    => 110.50,
    'Domingo'   => 0.00
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 16 · Sueldo semanal con funciones · Álvaro Calderón Pérez</title>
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
        <h2>Ejercicio 16 · Sueldo semanal con funciones</h2>
    </nav>
    <main>
        <h3>Recorrido con funciones de puntero (reset, key, current, next)</h3>
        <ul>
            <?php
            $sueldoTotal = 0;
            reset($aSueldoSemanal);

            while (key($aSueldoSemanal) !== null) {
                $dia = key($aSueldoSemanal);
                $sueldo = current($aSueldoSemanal);
                $sueldoTotal += $sueldo;

                echo "<li><strong>" . htmlspecialchars($dia) . ":</strong> " . number_format($sueldo, 2, ',', '.') . " €</li>";
                next($aSueldoSemanal);
            }
            ?>
        </ul>
        <p><strong>Sueldo total de la semana:</strong> <?php echo number_format($sueldoTotal, 2, ',', '.'); ?> €</p>

        <h3>Comprobación rápida con array_sum()</h3>
        <p><strong>Total con array_sum():</strong> <?php echo number_format(array_sum($aSueldoSemanal), 2, ',', '.'); ?> €</p>
    </main>
    <footer>
        <div>
            <a href="../../ACPDWESProyectoDWES/indexProyectoDWES.php">Álvaro Calderón Pérez</a>
            <a href="../indexProyectoTema3.php"><img src="../webroot/images/casa_blanca.png" alt="home"></a>
        </div>
    </footer>
</body>
</html>

