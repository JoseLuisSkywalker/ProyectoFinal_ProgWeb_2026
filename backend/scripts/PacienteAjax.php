<?php

ini_set("display_errors", 1);

ini_set("display_startup_errors", 1);

error_reporting(E_ALL);

require_once __DIR__ . "/../controllers/PacienteController.php";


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

$controlador = new PacienteController();


/*
 * ==========================================================
 * IDENTIFICAR ACCION SOLICITADA
 * ==========================================================
 */

$accion = $_POST["accion"] ?? $_GET["accion"] ?? "";


/*
 * ==========================================================
 * CONSULTAR TODOS LOS PACIENTES
 * ==========================================================
 */

if ($accion === "listar") {

    $pacientes = $controlador->obtenerPacientes();

    echo json_encode($pacientes);

    exit;

}


/*
 * ==========================================================
 * BUSCAR PACIENTES
 * ==========================================================
 */

if ($accion === "buscar") {

    $termino = trim($_GET["termino"] ?? "");

    $pacientes = $controlador->buscarPacientes($termino);

    echo json_encode($pacientes);

    exit;

}


/*
 * ==========================================================
 * ELIMINAR PACIENTE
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

    $idPaciente = $_POST["idPaciente"] ?? "";

    $resultado = $controlador->eliminarPaciente($idPaciente);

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
