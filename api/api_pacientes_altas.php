<?php

/*
 * ==========================================================
 * API ALTAS DE PACIENTES
 * ==========================================================
 * Método: POST      Roles: admin y medico
 *
 * Cuerpo: cadena JSON con los datos de el paciente.
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/PacienteController.php";

permitirMetodo("POST");

requerirToken(["admin", "medico"]);

$controlador = new PacienteController();

$resultado = $controlador->registrarPaciente(leerJson());

if ($resultado["exito"]) {

    $resultado["paciente"] = $controlador->obtenerPacientePorId($resultado["idPaciente"]);

}

responderResultado($resultado, 201);

?>
