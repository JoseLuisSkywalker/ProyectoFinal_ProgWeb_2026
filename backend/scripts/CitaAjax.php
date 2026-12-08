<?php

/*
 * ==========================================================
 * CONFIGURACION DE ERRORES
 * ==========================================================
 */

ini_set("display_errors", 0);

ini_set("display_startup_errors", 0);

ini_set("log_errors", 1);

error_reporting(E_ALL);

require_once __DIR__ . "/../controllers/CitaController.php";
require_once __DIR__ . "/../seguridad/Autenticacion.php";


/*
 * ==========================================================
 * CONFIGURAR RESPUESTA JSON
 * ==========================================================
 */

header("Content-Type: application/json; charset=UTF-8");


/*
 * ==========================================================
 * FUNCION PARA RESPONDER Y TERMINAR
 * ==========================================================
 */

function responderCita($datos, $codigoHttp = 200) {

    http_response_code($codigoHttp);

    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

    exit;

}


/*
 * ==========================================================
 * FUNCION PARA RESPONDER UN ERROR
 * ==========================================================
 */

function responderErrorCita($mensaje, $codigoHttp) {

    responderCita([
        "exito" => false,
        "error" => true,
        "mensaje" => $mensaje
    ], $codigoHttp);

}


try {

    /*
     * ======================================================
     * IDENTIFICAR METODO Y ACCION SOLICITADA
     * ======================================================
     */

    $metodo = $_SERVER["REQUEST_METHOD"] ?? "GET";

    $accion = $metodo === "POST"
        ? ($_POST["accion"] ?? "")
        : ($_GET["accion"] ?? "");

    if (!is_string($accion) || $accion === "") {

        responderErrorCita("No se indicó la acción solicitada.", 400);

    }

    $accionesPermitidas = [

        "listar" => "GET",

        "buscar" => "GET",

        "eliminar" => "POST"

    ];

    if (!array_key_exists($accion, $accionesPermitidas)) {

        responderErrorCita("La acción solicitada no es válida.", 400);

    }

    if ($metodo !== $accionesPermitidas[$accion]) {

        header("Allow: " . $accionesPermitidas[$accion]);

        responderErrorCita(
            "La acción \"$accion\" solo se permite por " . $accionesPermitidas[$accion] . ".",
            405
        );

    }


    /*
     * ======================================================
     * CREAR CONTROLADOR
     * ======================================================
     */

    /*
     * ======================================================
     * VERIFICAR SESION Y ROL
     * ======================================================
     * admin y medico tienen ABCC completo de citas
     */

    Autenticacion::requerirApi(["admin", "medico"]);

    $controlador = new CitaController();


    /*
     * ======================================================
     * CONSULTAR TODAS LAS CITAS
     * ======================================================
     */

    if ($accion === "listar") {

        responderCita($controlador->obtenerCitas());

    }


    /*
     * ======================================================
     * BUSCAR CITAS
     * ======================================================
     */

    if ($accion === "buscar") {

        $termino = $_GET["termino"] ?? "";

        if (!is_string($termino)) {

            responderErrorCita("El término de búsqueda no es válido.", 400);

        }

        responderCita($controlador->buscarCitas($termino));

    }


    /*
     * ======================================================
     * ELIMINAR CITA
     * ======================================================
     */

    if ($accion === "eliminar") {

        $id = $_POST["numCita"] ?? "";

        if ($id === "" || $id === null) {

            responderErrorCita("No se indicó la cita a eliminar.", 400);

        }

        $resultado = $controlador->eliminarCita($id);

        if ($resultado["exito"] === false) {


            $codigo = strpos($resultado["mensaje"], "no existe") !== false ? 404 : 400;

            responderCita($resultado, $codigo);

        }

        responderCita($resultado);

    }

} catch (RuntimeException $error) {


    responderErrorCita($error->getMessage(), 500);

} catch (Throwable $error) {


    error_log("[WellmeadowsHospital] " . $error->getMessage());

    responderErrorCita("Ocurrió un error inesperado en el servidor. Intente de nuevo.", 500);

}

?>
