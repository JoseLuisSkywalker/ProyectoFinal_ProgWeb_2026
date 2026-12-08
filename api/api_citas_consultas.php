<?php

/*
 * ==========================================================
 * API CONSULTAS DE CITAS
 * ==========================================================
 * Método: GET      Roles: admin y medico
 *
 *   api_citas_consultas.php            -> todos
 *   api_citas_consultas.php?buscar=ana -> búsqueda
 *   api_citas_consultas.php?id=5       -> uno solo
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/CitaController.php";

permitirMetodo("GET");

requerirToken(["admin", "medico"]);

$controlador = new CitaController();

if (isset($_GET["id"])) {

    $registro = $controlador->obtenerCitaPorId($_GET["id"]);

    if (!$registro) {

        responderError("No existe la cita con ese identificador.", 404);

    }

    responder(["exito" => true, "cita" => $registro]);

}

$buscar = is_string($_GET["buscar"] ?? null) ? trim($_GET["buscar"]) : "";

$registros = $buscar === "" ? $controlador->obtenerCitas() : $controlador->buscarCitas($buscar);

responder(["exito" => true, "total" => count($registros), "citas" => $registros]);

?>
