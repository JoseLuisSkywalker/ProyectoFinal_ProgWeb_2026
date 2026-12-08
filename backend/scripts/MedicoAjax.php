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

require_once __DIR__ . "/../controllers/MedicoController.php";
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

function responderMedico($datos, $codigoHttp = 200) {

    http_response_code($codigoHttp);

    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

    exit;

}


/*
 * ==========================================================
 * FUNCION PARA RESPONDER UN ERROR
 * ==========================================================
 */

function responderErrorMedico($mensaje, $codigoHttp) {

    responderMedico([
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

        responderErrorMedico("No se indicó la acción solicitada.", 400);

    }

    $accionesPermitidas = [

        "listar" => "GET",

        "buscar" => "GET",

        "eliminar" => "POST"

    ];

    if (!array_key_exists($accion, $accionesPermitidas)) {

        responderErrorMedico("La acción solicitada no es válida.", 400);

    }

    if ($metodo !== $accionesPermitidas[$accion]) {

        header("Allow: " . $accionesPermitidas[$accion]);

        responderErrorMedico(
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
     * listar / buscar -> admin y medico (solo consulta)
     * eliminar        -> solo admin
     */

    Autenticacion::requerirApi($accion === "eliminar" ? ["admin"] : ["admin", "medico"]);

    $controlador = new MedicoController();


    /*
     * ======================================================
     * CONSULTAR TODOS LOS MEDICOS
     * ======================================================
     */

    if ($accion === "listar") {

        responderMedico($controlador->obtenerMedicos());

    }


    /*
     * ======================================================
     * BUSCAR MEDICOS
     * ======================================================
     */

    if ($accion === "buscar") {

        $termino = $_GET["termino"] ?? "";

        if (!is_string($termino)) {

            responderErrorMedico("El término de búsqueda no es válido.", 400);

        }

        responderMedico($controlador->buscarMedicos($termino));

    }


    /*
     * ======================================================
     * ELIMINAR MEDICO
     * ======================================================
     */

    if ($accion === "eliminar") {

        $id = $_POST["idMedico"] ?? "";

        if ($id === "" || $id === null) {

            responderErrorMedico("No se indicó el médico a eliminar.", 400);

        }

        $resultado = $controlador->eliminarMedico($id);

        if ($resultado["exito"] === false) {

     

            $codigo = strpos($resultado["mensaje"], "no existe") !== false ? 404 : 400;

            responderMedico($resultado, $codigo);

        }

        responderMedico($resultado);

    }

} catch (RuntimeException $error) {


    responderErrorMedico($error->getMessage(), 500);

} catch (Throwable $error) {

    error_log("[WellmeadowsHospital] " . $error->getMessage());

    responderErrorMedico("Ocurrió un error inesperado en el servidor. Intente de nuevo.", 500);

}

?>
