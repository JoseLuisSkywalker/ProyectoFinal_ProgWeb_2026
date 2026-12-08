<?php

/*
 * ==========================================================
 * API CERRAR SESION
 * ==========================================================
 * Método: POST     Roles: admin, medico, invitado
 * Sube versionToken en la tabla Usuarios: TODOS los tokens de
 * ese usuario dejan de servir.
 */

require_once __DIR__ . "/api_comun.php";

permitirMetodo("POST");

$usuario = requerirToken(["admin", "medico", "invitado"]);

$autenticacionApi->cerrarSesion($usuario);

header_remove("X-Token-Renovado");

responder(["exito" => true, "mensaje" => "Sesión cerrada correctamente."]);

?>
