<?php

/*
 * ==========================================================
 * API CAMBIOS DE PACIENTES
 * ==========================================================
 * Método: PUT      Roles: admin y medico
 *
 * Cuerpo: cadena JSON con "idPaciente", los datos y "version"
 * (la que se recibió al consultar: bloqueo optimista contra
 * race condition). 409 -> otro usuario lo modificó; se regresa
 * el registro actual en "actual".
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/PacienteController.php";

permitirMetodo("PUT");

requerirToken(["admin", "medico"]);

$controlador = new PacienteController();

$datos = leerJson();

$id = idDeLaPeticion("idPaciente", $datos);

$resultado = $controlador->actualizarPaciente($id, $datos);

if ($resultado["exito"]) {

    $resultado["paciente"] = $controlador->obtenerPacientePorId($id);

}

$extra = !empty($resultado["conflicto"]) ? ["actual" => $controlador->obtenerPacientePorId($id)] : [];

responderResultado($resultado, 200, $extra);

?>
