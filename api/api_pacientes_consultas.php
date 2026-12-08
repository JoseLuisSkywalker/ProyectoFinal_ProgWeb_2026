<?php

/*
 * ==========================================================
 * API CONSULTAS DE PACIENTES
 * ==========================================================
 * Método: GET      Roles: admin y medico
 *
 *   api_pacientes_consultas.php            -> todos
 *   api_pacientes_consultas.php?buscar=ana -> búsqueda
 *   api_pacientes_consultas.php?id=5       -> uno solo
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/PacienteController.php";

permitirMetodo("GET");

requerirToken(["admin", "medico"]);

$controlador = new PacienteController();

if (isset($_GET["id"])) {

    $registro = $controlador->obtenerPacientePorId($_GET["id"]);

    if (!$registro) {

        responderError("No existe el paciente con ese identificador.", 404);

    }

    responder(["exito" => true, "paciente" => $registro]);

}

$buscar = is_string($_GET["buscar"] ?? null) ? trim($_GET["buscar"]) : "";

$registros = $buscar === "" ? $controlador->obtenerPacientes() : $controlador->buscarPacientes($buscar);

responder(["exito" => true, "total" => count($registros), "pacientes" => $registros]);

?>
