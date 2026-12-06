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

$accion = $_POST["accion"] ?? $_GET["accion"] ?? "";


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
 * ELIMINAR MEDICO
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

    $idMedico = $_POST["idMedico"] ?? "";

    $resultado = $controlador->eliminarMedico($idMedico);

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