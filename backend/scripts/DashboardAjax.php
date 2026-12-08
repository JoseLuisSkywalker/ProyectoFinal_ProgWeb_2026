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

require_once __DIR__ . "/../controllers/DashboardController.php";
require_once __DIR__ . "/../seguridad/Autenticacion.php";
require_once __DIR__ . "/../seguridad/Captcha.php";


/*
 * ==========================================================
 * CONFIGURAR RESPUESTA JSON
 * ==========================================================
 */

header("Content-Type: application/json; charset=UTF-8");

header("Cache-Control: no-store");


function responderDashboard($datos, $codigoHttp = 200) {

    http_response_code($codigoHttp);

    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

    exit;

}

function responderErrorDashboard($mensaje, $codigoHttp) {

    responderDashboard([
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

        responderErrorDashboard("No se indicó la acción solicitada.", 400);

    }

    $accionesPermitidas = [

        "resumen" => "GET",

        "proximas" => "GET",

        "actividad" => "GET",

        "depurar" => "POST",

        "consultarCita" => "POST"

    ];

    if (!array_key_exists($accion, $accionesPermitidas)) {

        responderErrorDashboard("La acción solicitada no es válida.", 400);

    }

    if ($metodo !== $accionesPermitidas[$accion]) {

        header("Allow: " . $accionesPermitidas[$accion]);

        responderErrorDashboard(
            "La acción \"$accion\" solo se permite por " . $accionesPermitidas[$accion] . ".",
            405
        );

    }


    /*
     * ======================================================
     * VERIFICAR SESION Y ROL
     * ======================================================
     * consultas -> admin y medico
     * depurar   -> solo admin
     * consultarCita -> invitado (paciente), admin y medico
     * (el invitado no tiene acceso a datos del hospital,
     *  solo puede consultar SU cita con sus datos)
     */

    $rolesPorAccion = [

        "depurar" => ["admin"],

        "consultarCita" => ["admin", "medico", "invitado"]

    ];

    Autenticacion::requerirApi($rolesPorAccion[$accion] ?? ["admin", "medico"]);


    /*
     * ======================================================
     * CONSULTA DE CITA PARA PACIENTES
     * ======================================================
     * Protección contra adivinar datos (fuerza bruta):
     *   1. Captcha obligatorio en cada intento.
     *   2. Después de 5 intentos fallidos se bloquea la
     *      consulta 10 minutos en esa sesión.
     */

    if ($accion === "consultarCita") {

        Captcha::iniciarSesion();

        $intentos = $_SESSION["citaIntentos"] ?? ["fallidos" => 0, "bloqueadoHasta" => 0];

        if ($intentos["bloqueadoHasta"] > time()) {

            $minutos = (int) ceil(($intentos["bloqueadoHasta"] - time()) / 60);

            responderErrorDashboard(
                "Demasiados intentos fallidos. Espere $minutos minuto(s) e intente de nuevo.",
                429
            );

        }

        if (!Captcha::validar($_POST["captcha"] ?? "")) {

            responderErrorDashboard("El código de verificación es incorrecto o expiró.", 400);

        }

        $controlador = new DashboardController();

        $resultado = $controlador->consultarCitaPaciente($_POST);

        if (!empty($resultado["sinCoincidencia"])) {

            $intentos["fallidos"]++;

            if ($intentos["fallidos"] >= 5) {

                $intentos = ["fallidos" => 0, "bloqueadoHasta" => time() + 600];

            }

            unset($resultado["sinCoincidencia"]);

        } elseif ($resultado["exito"]) {

            $intentos = ["fallidos" => 0, "bloqueadoHasta" => 0];

        }

        $_SESSION["citaIntentos"] = $intentos;

        responderDashboard($resultado, $resultado["exito"] ? 200 : 400);

    }

    $controlador = new DashboardController();


    if ($accion === "resumen") {

        responderDashboard(["exito" => true] + $controlador->obtenerResumen());

    }

    if ($accion === "proximas") {

        responderDashboard(["exito" => true, "citas" => $controlador->obtenerProximasCitas()]);

    }

    if ($accion === "actividad") {

        responderDashboard(["exito" => true, "actividad" => $controlador->obtenerActividadReciente()]);

    }

    if ($accion === "depurar") {

        $resultado = $controlador->depurarBitacora($_POST["dias"] ?? "");

        responderDashboard($resultado, $resultado["exito"] ? 200 : 400);

    }

} catch (RuntimeException $error) {

    responderErrorDashboard($error->getMessage(), 500);

} catch (Throwable $error) {

    error_log("[WellmeadowsHospital] " . $error->getMessage());

    responderErrorDashboard("Ocurrió un error inesperado en el servidor. Intente de nuevo.", 500);

}

?>
