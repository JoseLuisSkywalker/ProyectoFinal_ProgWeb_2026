<?php

/*
 * ==========================================================
 * API BAJAS DE MEDICOS
 * ==========================================================
 * Método: DELETE      Roles: solo admin
 *
 *   api_medicos_bajas.php?id=5   (o JSON {"idMedico": 5})
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/MedicoController.php";

permitirMetodo("DELETE");

requerirToken(["admin"]);

$controlador = new MedicoController();

$id = idDeLaPeticion("idMedico", isset($_GET["id"]) ? [] : leerJson());

responderResultado($controlador->eliminarMedico($id));

?>
