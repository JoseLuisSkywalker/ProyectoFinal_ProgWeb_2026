<?php

/*
 * ==========================================================
 * API CONSULTAS DE MEDICOS
 * ==========================================================
 * Método: GET      Roles: admin y medico
 *
 *   api_medicos_consultas.php            -> todos
 *   api_medicos_consultas.php?buscar=ana -> búsqueda
 *   api_medicos_consultas.php?id=5       -> uno solo
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/MedicoController.php";

permitirMetodo("GET");

requerirToken(["admin", "medico"]);

$controlador = new MedicoController();

if (isset($_GET["id"])) {

    $registro = $controlador->obtenerMedicoPorId($_GET["id"]);

    if (!$registro) {

        responderError("No existe el médico con ese identificador.", 404);

    }

    responder(["exito" => true, "medico" => $registro]);

}

$buscar = is_string($_GET["buscar"] ?? null) ? trim($_GET["buscar"]) : "";

$registros = $buscar === "" ? $controlador->obtenerMedicos() : $controlador->buscarMedicos($buscar);

responder(["exito" => true, "total" => count($registros), "medicos" => $registros]);

?>
