<?php

/*
 * ==========================================================
 * API DEPURAR BITACORA
 * ==========================================================
 * Método: POST     Roles: solo admin
 * JSON: {"dias": 30}  -> borra movimientos con más de 30 días.
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/DashboardController.php";

permitirMetodo("POST");

requerirToken(["admin"]);

$datos = leerJson();

responderResultado((new DashboardController())->depurarBitacora($datos["dias"] ?? ""));

?>
