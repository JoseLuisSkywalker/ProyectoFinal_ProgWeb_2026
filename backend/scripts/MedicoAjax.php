<?php

ini_set("display_errors", 1);

ini_set("display_startup_errors", 1);

error_reporting(E_ALL);

require_once __DIR__ . "/../controllers/MedicoController.php";


/*
 * ==========================================================
 * CONFIGURAR RESPUESTA JSON
 * ==========================================================
 */

header("Content-Type: application/json; charset=UTF-8");


/*
 * ==========================================================
 * CREAR CONTROLADOR
 * ==========================================================
 */

$controlador = new MedicoController();


/*
 * ==========================================================
 * IDENTIFICAR ACCION SOLICITADA
 * ==========================================================
 */

$accion = $_GET["accion"] ?? "";


/*
 * ==========================================================
 * CONSULTAR TODOS LOS MEDICOS
 * ==========================================================
 */

if ($accion === "listar") {

    $medicos = $controlador->obtenerMedicos();

    echo json_encode($medicos);

    exit;

}


/*
 * ==========================================================
 * BUSCAR MEDICOS
 * ==========================================================
 */

if ($accion === "buscar") {

    $termino = trim($_GET["termino"] ?? "");

    $medicos = $controlador->buscarMedicos($termino);

    echo json_encode($medicos);

    exit;

}


/*
 * ==========================================================
 * ACCION NO VALIDA
 * ==========================================================
 */

http_response_code(400);

echo json_encode([
    "error" => true,
    "mensaje" => "La acción solicitada no es válida."
]);

?>