<?php

require_once __DIR__ . "/../config/ConexionBD.php";

/*
 * ==========================================================
 * MANEJADOR DE ERRORES DE BASE DE DATOS
 * ==========================================================
 */

class ManejadorErroresBD {

    public const CODIGOS_CONEXION = [1044, 1045, 1049, 2002, 2005, 2006, 2013];


    /*
     * ==========================================================
     * OBTENER EL CODIGO NUMERICO DE MYSQL
     * ==========================================================
     */

    public static function codigoMySQL(PDOException $error) {

        if (isset($error->errorInfo[1]) && is_numeric($error->errorInfo[1])) {

            return (int) $error->errorInfo[1];

        }

        return is_numeric($error->getCode()) ? (int) $error->getCode() : 0;

    }


    /*
     * ==========================================================
     * ES UN ERROR DE CONEXION?
     * ==========================================================
     */

    public static function esErrorConexion(PDOException $error) {

        return $error instanceof ErrorConexionBD
            || in_array(self::codigoMySQL($error), self::CODIGOS_CONEXION, true);

    }


    /*
     * ==========================================================
     * TRADUCIR LA EXCEPCION A UN MENSAJE PARA EL USUARIO
     * ==========================================================
     */

    public static function mensaje(PDOException $error, $mensajeGeneral, $mensajesEspecificos = []) {

        error_log("[WellmeadowsHospital] " . $error->getMessage());

        if (self::esErrorConexion($error)) {

            return "No fue posible conectar con la base de datos. Verifique que se tenga una conexion correcta de la base de datos e intente de nuevo.";

        }

        $codigo = self::codigoMySQL($error);

        if (isset($mensajesEspecificos[$codigo])) {

            return $mensajesEspecificos[$codigo];

        }

        switch ($codigo) {

            case 1062:
                return "Ya existe un registro con esos datos.";

            case 1451:
                return "No se puede completar la operación porque existen registros relacionados.";

            case 1452:
                return "El registro relacionado ya no existe. Actualice la página e intente de nuevo.";

            case 1406:
                return "Uno de los campos excede la longitud permitida.";

            case 1264:
                return "Uno de los valores numéricos está fuera del rango permitido.";

            case 1265:
            case 1366:
                return "Uno de los campos tiene un tipo de dato incorrecto.";

            case 1292:
                return "La fecha u hora enviada no es válida.";

            case 1048:
                return "Falta un campo obligatorio.";

        }

        return $mensajeGeneral;

    }


    /*
     * ==========================================================
     * CONVERTIR A RuntimeException PARA CONSULTAS
     * ==========================================================
     */

    public static function excepcionConsulta(PDOException $error, $mensajeGeneral) {

        return new RuntimeException(self::mensaje($error, $mensajeGeneral), 0, $error);

    }

}

?>
