<?php

/*
 * ==========================================================
 * API ESTADO (PRUEBA DE CONEXION)
 * ==========================================================
 * Método: GET      Público
 * Sirve para comprobar desde Android o el navegador que la URL
 * es correcta y que hay conexión con la base de datos.
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/config/ConexionBD.php";

permitirMetodo("GET");

try {

    ConexionBDWellmeadows::getInstancia()->getConexion()->query("SELECT 1");

} catch (Throwable $error) {

    error_log("[WellmeadowsHospital API] " . $error->getMessage());

    responderError("La API funciona, pero no hay conexión con la base de datos.", 503);

}

responder(["exito" => true, "mensaje" => "La API funciona correctamente.", "baseDatos" => "conectada"]);

?>
