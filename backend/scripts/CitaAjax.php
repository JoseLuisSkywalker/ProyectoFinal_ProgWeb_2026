<?php

ini_set("display_errors", 1);

ini_set("display_startup_errors", 1);

error_reporting(E_ALL);

require_once __DIR__ . "/../controllers/CitaController.php";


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

$controlador = new CitaController();


/*
 * ==========================================================
 * IDENTIFICAR ACCION SOLICITADA
 * ==========================================================
 */

$accion = $_POST["accion"] ?? $_GET["accion"] ?? "";


/*
 * ==========================================================
 * CONSULTAR TODAS LAS CITAS
 * ==========================================================
 */

if ($accion === "listar") {

    $citas = $controlador->obtenerCitas();

    echo json_encode($citas);

    exit;

}


/*
 * ==========================================================
 * BUSCAR CITAS
 * ==========================================================
 */

if ($accion === "buscar") {

    $termino = trim($_GET["termino"] ?? "");

    $citas = $controlador->buscarCitas($termino);

    echo json_encode($citas);

    exit;

}


/*
 * ==========================================================
 * ELIMINAR CITA
 * ==========================================================
 * Solo se acepta por POST porque modifica la base de datos.
 */

if ($accion === "eliminar") {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {

        http_response_code(405);

        echo json_encode([
            "exito" => false,
            "mensaje" => "La eliminacion solo se permite por POST."
        ]);

        exit;

    }

    $numCita = $_POST["numCita"] ?? "";

    $resultado = $controlador->eliminarCita($numCita);

    if ($resultado["exito"] === false) {

        http_response_code(400);

    }

    echo json_encode($resultado);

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
