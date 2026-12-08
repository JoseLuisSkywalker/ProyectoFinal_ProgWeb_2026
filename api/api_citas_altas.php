<?php

/*
 * ==========================================================
 * API ALTAS DE CITAS
 * ==========================================================
 * Método: POST      Roles: admin y medico
 *
 * Cuerpo: cadena JSON con los datos de la cita.
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/CitaController.php";

permitirMetodo("POST");

requerirToken(["admin", "medico"]);

$controlador = new CitaController();

$resultado = $controlador->registrarCita(leerJson());

if ($resultado["exito"]) {

    $resultado["cita"] = $controlador->obtenerCitaPorId($resultado["numCita"]);

}

responderResultado($resultado, 201);

?>
