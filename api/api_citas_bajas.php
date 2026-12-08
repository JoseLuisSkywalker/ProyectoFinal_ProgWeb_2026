<?php

/*
 * ==========================================================
 * API BAJAS DE CITAS
 * ==========================================================
 * Método: DELETE      Roles: admin y medico
 *
 *   api_citas_bajas.php?id=5   (o JSON {"numCita": 5})
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/CitaController.php";

permitirMetodo("DELETE");

requerirToken(["admin", "medico"]);

$controlador = new CitaController();

$id = idDeLaPeticion("numCita", isset($_GET["id"]) ? [] : leerJson());

responderResultado($controlador->eliminarCita($id));

?>
