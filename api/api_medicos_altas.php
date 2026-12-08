<?php

/*
 * ==========================================================
 * API ALTAS DE MEDICOS
 * ==========================================================
 * Método: POST      Roles: solo admin
 *
 * Cuerpo: cadena JSON con los datos de el médico.
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/MedicoController.php";

permitirMetodo("POST");

requerirToken(["admin"]);

$controlador = new MedicoController();

$resultado = $controlador->registrarMedico(leerJson());

if ($resultado["exito"]) {

    $resultado["medico"] = $controlador->obtenerMedicoPorId($resultado["idMedico"]);

}

responderResultado($resultado, 201);

?>
