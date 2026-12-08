<?php

/*
 * ==========================================================
 * API USUARIO ACTUAL (¿EL TOKEN SIGUE VALIDO?)
 * ==========================================================
 * Método: GET      Roles: admin, medico, invitado
 * Útil al abrir la app: si responde 401, mostrar el Login.
 */

require_once __DIR__ . "/api_comun.php";

permitirMetodo("GET");

responder(["exito" => true, "usuario" => requerirToken(["admin", "medico", "invitado"])]);

?>
