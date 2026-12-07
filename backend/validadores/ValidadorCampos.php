<?php

/*
 * ==========================================================
 * VALIDADOR DE CAMPOS
 * ==========================================================
 */

class ValidadorCampos {

    /*
     * ----------------------------------------------------------
     * LONGITUD MAXIMA DE LOS CAMPOS VARCHAR(45)
     * ----------------------------------------------------------
     */

    public const LONGITUD_TEXTO = 45;


    /*
     * ==========================================================
     * OBTENER UN TEXTO LIMPIO DEL ARREGLO DE DATOS
     * ==========================================================
     */

    public static function texto($datos, $clave) {

        $valor = $datos[$clave] ?? "";

        if ($valor === null) {

            return "";

        }

        if (!is_scalar($valor)) {

            return null;

        }

        $valor = preg_replace("/\s+/u", " ", (string) $valor);


        if ($valor === null) {

            return null;

        }

        return trim($valor);

    }


    /*
     * ==========================================================
     * VERIFICAR LONGITUD MAXIMA (EN CARACTERES, NO BYTES)
     * ==========================================================
     */

    public static function longitudValida($valor, $maximo = self::LONGITUD_TEXTO) {

        return mb_strlen($valor, "UTF-8") <= $maximo;

    }


    /*
     * ==========================================================
     * NOMBRES Y APELLIDOS
     * ==========================================================
     */

    public static function esNombre($valor) {

        return preg_match("/^\p{L}+(?: \p{L}+)*$/u", $valor) === 1;

    }


    /*
     * ==========================================================
     * CIUDAD
     * ==========================================================
     */

    public static function esCiudad($valor) {

        return preg_match("/^\p{L}[\p{L}. ]*$/u", $valor) === 1;

    }


    /*
     * ==========================================================
     * CALLE
     * ==========================================================
     */

    public static function esCalle($valor) {

        return preg_match("/^[\p{L}0-9 .,#\-]+$/u", $valor) === 1
            && preg_match("/\p{L}/u", $valor) === 1;

    }


    /*
     * ==========================================================
     * TELEFONO: EXACTAMENTE 10 DIGITOS
     * ==========================================================
     */

    public static function esTelefono($valor) {

        return preg_match("/^[0-9]{10}$/", $valor) === 1;

    }


    /*
     * ==========================================================
     * ENTERO DENTRO DE UN RANGO
     * ==========================================================
     * Acepta "5" o 5, rechaza "5.2", "05abc", "", etc.
     */

    public static function esEnteroEnRango($valor, $minimo, $maximo) {

        if (!is_scalar($valor)) {

            return false;

        }

        return filter_var(
            $valor,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => $minimo, "max_range" => $maximo]]
        ) !== false;

    }


    /*
     * ==========================================================
     * IDENTIFICADOR (ENTERO POSITIVO DENTRO DE INT DE MYSQL)
     * ==========================================================
     */

    public static function esId($valor) {

        return self::esEnteroEnRango($valor, 1, 2147483647);

    }


    /*
     * ==========================================================
     * FECHA CON FORMATO AAAA-MM-DD
     * ==========================================================
     */

    public static function fecha($valor) {

        $fecha = DateTime::createFromFormat("!Y-m-d", $valor);

        if ($fecha === false || $fecha->format("Y-m-d") !== $valor) {

            return null;

        }

        return $fecha;

    }


    /*
     * ==========================================================
     * HORA CON FORMATO HH:MM O HH:MM:SS (24 HORAS)
     * ==========================================================
     */

    public static function hora($valor) {

        if (preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/", $valor) !== 1) {

            return null;

        }

        return substr($valor, 0, 5) . ":00";

    }


    /*
     * ==========================================================
     * RESPUESTA DE ERROR ESTANDAR
     * ==========================================================
     */

    public static function error($mensaje) {

        return [
            "exito" => false,
            "mensaje" => $mensaje
        ];

    }

}

?>
