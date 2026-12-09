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

require_once __DIR__ . "/../controllers/UsuarioController.php";
require_once __DIR__ . "/../seguridad/Autenticacion.php";


/*
 * ==========================================================
 * CONFIGURAR RESPUESTA JSON
 * ==========================================================
 */

header("Content-Type: application/json; charset=UTF-8");

header("Cache-Control: no-store");


function responderUsuario($datos, $codigoHttp = 200) {

    http_response_code($codigoHttp);

    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

    exit;

}


function responderErrorUsuario($mensaje, $codigoHttp) {

    responderUsuario([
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

        responderErrorUsuario("No se indicó la acción solicitada.", 400);

    }

    $accionesPermitidas = [

        "listar" => "GET",

        "restablecer" => "POST"

    ];

    if (!array_key_exists($accion, $accionesPermitidas)) {

        responderErrorUsuario("La acción solicitada no es válida.", 400);

    }

    if ($metodo !== $accionesPermitidas[$accion]) {

        header("Allow: " . $accionesPermitidas[$accion]);

        responderErrorUsuario(
            "La acción \"$accion\" solo se permite por " . $accionesPermitidas[$accion] . ".",
            405
        );

    }


    /*
     * ======================================================
     * VERIFICAR SESION Y ROL: SOLO ADMINISTRADOR
     * ======================================================
     */

    Autenticacion::requerirApi(["admin"]);

    $controlador = new UsuarioController();


    /*
     * ======================================================
     * LISTAR CUENTAS DE MEDICOS
     * ======================================================
     */

    if ($accion === "listar") {

        responderUsuario($controlador->obtenerCuentas());

    }


    /*
     * ======================================================
     * RESTABLECER CONTRASEÑA
     * ======================================================
     */

    if ($accion === "restablecer") {

        $resultado = $controlador->restablecerPassword(
            $_POST["idUsuario"] ?? "",
            $_POST["password"] ?? "",
            $_POST["confirmacion"] ?? ""
        );

        if ($resultado["exito"] === false) {

            $codigo = strpos($resultado["mensaje"], "no existe") !== false ? 404 : 400;

            responderUsuario($resultado, $codigo);

        }

        responderUsuario($resultado);

    }

} catch (RuntimeException $error) {

    responderErrorUsuario($error->getMessage(), 500);

} catch (Throwable $error) {

    error_log("[WellmeadowsHospital] " . $error->getMessage());

    responderErrorUsuario("Ocurrió un error inesperado en el servidor. Intente de nuevo.", 500);

}

?>
