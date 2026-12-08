<?php

/*
 * ==========================================================
 * API BAJAS DE PACIENTES
 * ==========================================================
 * Método: DELETE      Roles: admin y medico
 *
 *   api_pacientes_bajas.php?id=5   (o JSON {"idPaciente": 5})
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/PacienteController.php";

permitirMetodo("DELETE");

requerirToken(["admin", "medico"]);

$controlador = new PacienteController();

$id = idDeLaPeticion("idPaciente", isset($_GET["id"]) ? [] : leerJson());

responderResultado($controlador->eliminarPaciente($id));

?>
