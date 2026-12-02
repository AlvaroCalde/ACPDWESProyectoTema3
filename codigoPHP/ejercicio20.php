<?php
/**
 * Clase de validación de formularios.
 * Convierte la librería procedimental en métodos estáticos encapsulados.
 *
 * @author Álvaro Calderón Pérez
 * @since 02/12/2026
 * @version 1.0
 */
class ValidacionFormularios {

    /**
     * Comprueba que una cadena no esté vacía (tras eliminar espacios).
     *
     * @param string $cadena Valor introducido por el usuario.
     * @return string|null Mensaje de error o null si es válido.
     */
    public static function comprobarNoVacio(string $cadena): ?string {
        $cadena = trim($cadena);
        if (empty($cadena) && $cadena !== '0') {
            return "Campo vacío.";
        }
        return null;
    }

    /**
     * Comprueba que la longitud de una cadena esté dentro del rango indicado.
     *
     * @param string $cadena Cadena a comprobar.
     * @param int $maximo Longitud máxima permitida.
     * @param int $minimo Longitud mínima permitida.
     * @return string|null Mensaje de error o null si es válido.
     */
    private static function comprobarLongitud(string $cadena, int $maximo, int $minimo): ?string {
        $longitud = mb_strlen($cadena, 'UTF-8');
        if ($longitud > $maximo) {
            return "El tamaño máximo es de {$maximo} caracteres.";
        }
        if ($longitud < $minimo) {
            return "El tamaño mínimo es de {$minimo} caracteres.";
        }
        return null;
    }

    /**
     * Valida una cadena alfabética (letras, tildes, ñ y espacios).
     *
     * @param string $cadena Cadena a validar.
     * @param int $maximo Longitud máxima.
     * @param int $minimo Longitud mínima.
     * @param int $obligatorio 1 si es obligatorio, 0 si es opcional.
     * @return string|null Mensaje de error o null si es válido.
     */
    public static function comprobarAlfabetico(string $cadena, int $maximo = 1000, int $minimo = 1, int $obligatorio = 0): ?string {
        $cadena = trim($cadena);

        if ($obligatorio === 1) {
            $error = self::comprobarNoVacio($cadena);
            if ($error !== null) {
                return $error;
            }
        } elseif ($cadena === '') {
            return null;
        }

        if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚüÜñÑ\s]+$/u', $cadena)) {
            return "Solo se admiten caracteres alfabéticos.";
        }

        return self::comprobarLongitud($cadena, $maximo, $minimo);
    }

    /**
     * Valida una cadena alfanumérica (letras, números y espacios).
     *
     * @param string $cadena Cadena a validar.
     * @param int $maximo Longitud máxima.
     * @param int $minimo Longitud mínima.
     * @param int $obligatorio 1 si es obligatorio, 0 si es opcional.
     * @return string|null Mensaje de error o null si es válido.
     */
    public static function comprobarAlfaNumerico(string $cadena, int $maximo = 1000, int $minimo = 1, int $obligatorio = 0): ?string {
        $cadena = trim($cadena);

        if ($obligatorio === 1) {
            $error = self::comprobarNoVacio($cadena);
            if ($error !== null) {
                return $error;
            }
        } elseif ($cadena === '') {
            return null;
        }

        if (!preg_match('/^[a-zA-Z0-9áéíóúÁÉÍÓÚüÜñÑ\s]+$/u', $cadena)) {
            return "Solo se admiten caracteres alfanuméricos.";
        }

        return self::comprobarLongitud($cadena, $maximo, $minimo);
    }

    /**
     * Valida un número entero dentro de un rango.
     *
     * @param string $numero Valor a validar.
     * @param int $maximo Valor máximo permitido.
     * @param int $minimo Valor mínimo permitido.
     * @param int $obligatorio 1 si es obligatorio, 0 si es opcional.
     * @return string|null Mensaje de error o null si es válido.
     */
    public static function comprobarEntero(string $numero, int $maximo = PHP_INT_MAX, int $minimo = PHP_INT_MIN, int $obligatorio = 0): ?string {
        $numero = trim($numero);

        if ($obligatorio === 1) {
            $error = self::comprobarNoVacio($numero);
            if ($error !== null) {
                return $error;
            }
        } elseif ($numero === '') {
            return null;
        }

        if (filter_var($numero, FILTER_VALIDATE_INT) === false) {
            return "El valor debe ser un número entero.";
        }

        $entero = (int) $numero;
        if ($entero < $minimo || $entero > $maximo) {
            return "El valor debe estar entre {$minimo} y {$maximo}.";
        }

        return null;
    }

    /**
     * Valida un número decimal (float) dentro de un rango.
     *
     * @param string $numero Valor a validar.
     * @param float $maximo Valor máximo permitido.
     * @param float $minimo Valor mínimo permitido.
     * @param int $obligatorio 1 si es obligatorio, 0 si es opcional.
     * @return string|null Mensaje de error o null si es válido.
     */
    public static function comprobarFloat(string $numero, float $maximo = PHP_FLOAT_MAX, float $minimo = -PHP_FLOAT_MAX, int $obligatorio = 0): ?string {
        $numero = str_replace(',', '.', trim($numero));

        if ($obligatorio === 1) {
            $error = self::comprobarNoVacio($numero);
            if ($error !== null) {
                return $error;
            }
        } elseif ($numero === '') {
            return null;
        }

        if (filter_var($numero, FILTER_VALIDATE_FLOAT) === false) {
            return "El valor debe ser un número decimal.";
        }

        $decimal = (float) $numero;
        if ($decimal < $minimo || $decimal > $maximo) {
            return "El valor debe estar entre {$minimo} y {$maximo}.";
        }

        return null;
    }

    /**
     * Valida una dirección de correo electrónico.
     *
     * @param string $email Correo electrónico a validar.
     * @param int $obligatorio 1 si es obligatorio, 0 si es opcional.
     * @return string|null Mensaje de error o null si es válido.
     */
    public static function validarEmail(string $email, int $obligatorio = 0): ?string {
        $email = trim($email);

        if ($obligatorio === 1) {
            $error = self::comprobarNoVacio($email);
            if ($error !== null) {
                return $error;
            }
        } elseif ($email === '') {
            return null;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Formato de correo electrónico no válido.";
        }

        return null;
    }

    /**
     * Valida una fecha en formato 'Y-m-d'.
     *
     * @param string $fecha Fecha a validar.
     * @param string $fechaMaxima Fecha máxima permitida ('Y-m-d').
     * @param string $fechaMinima Fecha mínima permitida ('Y-m-d').
     * @param int $obligatorio 1 si es obligatorio, 0 si es opcional.
     * @return string|null Mensaje de error o null si es válido.
     */
    public static function validarFecha(string $fecha, string $fechaMaxima = '2100-12-31', string $fechaMinima = '1900-01-01', int $obligatorio = 0): ?string {
        $fecha = trim($fecha);

        if ($obligatorio === 1) {
            $error = self::comprobarNoVacio($fecha);
            if ($error !== null) {
                return $error;
            }
        } elseif ($fecha === '') {
            return null;
        }

        $oFecha = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$oFecha || $oFecha->format('Y-m-d') !== $fecha) {
            return "Formato de fecha no válido (use AAAA-MM-DD).";
        }

        if ($oFecha > new DateTime($fechaMaxima) || $oFecha < new DateTime($fechaMinima)) {
            return "La fecha debe estar entre {$fechaMinima} y {$fechaMaxima}.";
        }

        return null;
    }

    /**
     * Valida una contraseña según longitud y tipo de complejidad.
     *
     * @param string $password Contraseña a validar.
     * @param int $maximo Longitud máxima.
     * @param int $minimo Longitud mínima.
     * @param int $tipo 1: solo letras, 2: letras y números, 3: mayúscula, minúscula, número y símbolo.
     * @param int $obligatorio 1 si es obligatorio, 0 si es opcional.
     * @return string|null Mensaje de error o null si es válido.
     */
    public static function validarPassword(string $password, int $maximo = 32, int $minimo = 4, int $tipo = 2, int $obligatorio = 1): ?string {
        $password = trim($password);

        if ($obligatorio === 1) {
            $error = self::comprobarNoVacio($password);
            if ($error !== null) {
                return $error;
            }
        } elseif ($password === '') {
            return null;
        }

        $errorLongitud = self::comprobarLongitud($password, $maximo, $minimo);
        if ($errorLongitud !== null) {
            return $errorLongitud;
        }

        switch ($tipo) {
            case 1:
                if (!preg_match('/^[a-zA-Z]+$/', $password)) {
                    return "La contraseña solo puede contener letras.";
                }
                break;
            case 2:
                if (!preg_match('/^[a-zA-Z0-9]+$/', $password)) {
                    return "La contraseña solo puede contener letras y números.";
                }
                break;
            case 3:
                if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/', $password)) {
                    return "La contraseña debe incluir mayúscula, minúscula, número y símbolo.";
                }
                break;
        }

        return null;
    }
}

