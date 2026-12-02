<?php
/**
 * @author Álvaro Calderón Pérez
 * @since 02/12/2026
 * @description Ejercicio 13: Función que cuenta el número de visitas a la página actual desde una fecha concreta.
 */

/**
 * Cuenta y registra las visitas a la página a partir de una fecha determinada.
 *
 * @param string $fechaInicio Fecha de inicio en formato 'Y-m-d' (ej. '2026-11-01').
 * @param string $rutaFichero Ruta del archivo donde se almacena el contador.
 * @return int Número total de visitas acumuladas desde la fecha indicada.
 */
function contarVisitasDesdeFecha(string $fechaInicio, string $rutaFichero = '../tmp/visitas_ej13.txt'): int {
    // Instancia la fecha actual y la fecha límite de inicio para poder compararlas
    $oFechaActual = new DateTime();
    $oFechaInicio = new DateTime($fechaInicio);

    // Si aún no hemos llegado a la fecha de inicio, no contamos visitas
    if ($oFechaActual < $oFechaInicio) {
        return 0;
    }

    // Obtiene la ruta del directorio padre y lo crea de forma recursiva si no existe
    $directorio = dirname($rutaFichero);
    if (!is_dir($directorio)) {
        mkdir($directorio, 0775, true);
    }

    // Inicializa el contador por si el fichero no existe o ha cambiado la fecha de inicio
    $visitas = 0;

    // Si el fichero ya existe, lee su contenido JSON y verifica que corresponda a la misma fecha de inicio
    if (file_exists($rutaFichero)) {
        $contenido = file_get_contents($rutaFichero);
        $datos = json_decode($contenido, true); // Decodifica el JSON como array asociativo

        // Solo recupera las visitas acumuladas si la estructura es válida y la fecha coincide
        if (is_array($datos) && isset($datos['fechaInicio'], $datos['visitas']) && $datos['fechaInicio'] === $fechaInicio) {
            $visitas = (int) $datos['visitas'];
        }
    }

    // Incrementa el contador con la visita actual y prepara el nuevo JSON
    $visitas++;
    $nuevoContenido = json_encode([
        'fechaInicio' => $fechaInicio,
        'visitas' => $visitas
    ]);

    // Guarda el archivo usando bloqueo exclusivo (LOCK_EX) para evitar corrupción si hay visitas simultáneas
    file_put_contents($rutaFichero, $nuevoContenido, LOCK_EX);

    return $visitas;
}

// Configuración de la fecha de inicio y obtención del total de visitas
$fechaDesde = '2026-11-01';
$oFechaMostrar = new DateTime($fechaDesde); // Objeto DateTime para formatear la fecha en la vista
$numVisitas = contarVisitasDesdeFecha($fechaDesde);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 13 · Contador de visitas · Álvaro Calderón Pérez</title>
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
        <h2>Ejercicio 13 · Contador de visitas</h2>
    </nav>

    <main>
        <h3>Registro de visitas</h3>
        <!-- Muestra el total de visitas ajustando singular/plural y la fecha en formato español (d/m/Y) -->
        <p>
            Esta página ha recibido <strong><?php echo $numVisitas; ?></strong>
            <?php echo ($numVisitas === 1) ? 'visita' : 'visitas'; ?>
            desde el <strong><?php echo $oFechaMostrar->format('d/m/Y'); ?></strong>.
        </p>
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

