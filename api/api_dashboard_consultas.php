<?php

/*
 * ==========================================================
 * API CONSULTAS DEL DASHBOARD
 * ==========================================================
 * Método: GET      Roles: admin, medico
 *   api_dashboard_consultas.php                  -> todo
 *   api_dashboard_consultas.php?seccion=resumen  -> tarjetas + médicos con más citas
 *   api_dashboard_consultas.php?seccion=proximas -> próximas citas
 *   api_dashboard_consultas.php?seccion=actividad-> bitácora reciente
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/DashboardController.php";

permitirMetodo("GET");

requerirToken(["admin", "medico"]);

$controlador = new DashboardController();

$seccion = $_GET["seccion"] ?? "todo";

$respuesta = ["exito" => true];

if ($seccion === "todo" || $seccion === "resumen") {

    $resumen = $controlador->obtenerResumen();

    $respuesta["resumen"] = $resumen["resumen"];

    $respuesta["medicosMasCitas"] = $resumen["medicos"];

}

if ($seccion === "todo" || $seccion === "proximas") {

    $respuesta["proximasCitas"] = $controlador->obtenerProximasCitas();

}

if ($seccion === "todo" || $seccion === "actividad") {

    $respuesta["actividad"] = $controlador->obtenerActividadReciente();

}

if (count($respuesta) === 1) {

    responderError("La sección no es válida. Use: todo, resumen, proximas o actividad.", 400);

}

responder($respuesta);

?>
