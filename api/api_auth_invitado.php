<?php

/*
 * ==========================================================
 * API ENTRAR COMO INVITADO (PACIENTE)
 * ==========================================================
 * Método: POST     Público
 * Token con rol "invitado": solo sirve para consultar su cita.
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/AuthController.php";

permitirMetodo("POST");

$resultado = (new AuthController())->iniciarSesionInvitado();

responder([
    "exito" => true,
    "mensaje" => $resultado["mensaje"],
    "token" => $resultado["token"],
    "expiraEn" => $resultado["duracion"],
    "usuario" => ["idUsuario" => null, "usuario" => "invitado", "rol" => "invitado", "idMedico" => null]
]);

?>
