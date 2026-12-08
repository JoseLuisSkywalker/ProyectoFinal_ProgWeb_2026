<?php

/*
 * ==========================================================
 * API CAMBIOS DE CITAS
 * ==========================================================
 * Método: PUT      Roles: admin y medico
 *
 * Cuerpo: cadena JSON con "numCita", los datos y "version"
 * (la que se recibió al consultar: bloqueo optimista contra
 * race condition). 409 -> otro usuario lo modificó; se regresa
 * el registro actual en "actual".
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/CitaController.php";

permitirMetodo("PUT");

requerirToken(["admin", "medico"]);

$controlador = new CitaController();

$datos = leerJson();

$id = idDeLaPeticion("numCita", $datos);

$resultado = $controlador->actualizarCita($id, $datos);

if ($resultado["exito"]) {

    $resultado["cita"] = $controlador->obtenerCitaPorId($id);

}

$extra = !empty($resultado["conflicto"]) ? ["actual" => $controlador->obtenerCitaPorId($id)] : [];

responderResultado($resultado, 200, $extra);

?>
