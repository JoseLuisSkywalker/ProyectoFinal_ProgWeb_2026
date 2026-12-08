<?php

/*
 * ==========================================================
 * API CAMBIOS DE MEDICOS
 * ==========================================================
 * Método: PUT      Roles: solo admin
 *
 * Cuerpo: cadena JSON con "idMedico", los datos y "version"
 * (la que se recibió al consultar: bloqueo optimista contra
 * race condition). 409 -> otro usuario lo modificó; se regresa
 * el registro actual en "actual".
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/MedicoController.php";

permitirMetodo("PUT");

requerirToken(["admin"]);

$controlador = new MedicoController();

$datos = leerJson();

$id = idDeLaPeticion("idMedico", $datos);

$resultado = $controlador->actualizarMedico($id, $datos);

if ($resultado["exito"]) {

    $resultado["medico"] = $controlador->obtenerMedicoPorId($id);

}

$extra = !empty($resultado["conflicto"]) ? ["actual" => $controlador->obtenerMedicoPorId($id)] : [];

responderResultado($resultado, 200, $extra);

?>
