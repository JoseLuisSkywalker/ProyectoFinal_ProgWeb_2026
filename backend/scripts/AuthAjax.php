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

require_once __DIR__ . "/../controllers/AuthController.php";
require_once __DIR__ . "/../config/ConfigSeguridad.php";
require_once __DIR__ . "/../seguridad/Captcha.php";


/*
 * ==========================================================
 * CONFIGURAR RESPUESTA JSON
 * ==========================================================
 */

header("Content-Type: application/json; charset=UTF-8");

header("Cache-Control: no-store");


function responderAuth($datos, $codigoHttp = 200) {

    http_response_code($codigoHttp);

    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

    exit;

}

function responderErrorAuth($mensaje, $codigoHttp) {

    responderAuth([
        "exito" => false,
        "error" => true,
        "mensaje" => $mensaje
    ], $codigoHttp);

}


try {

    /*
     * ======================================================
     * SOLO SE ACEPTA POST
     * ======================================================
     */

    if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {

        header("Allow: POST");

        responderErrorAuth("Método no permitido.", 405);

    }

    $accion = $_POST["accion"] ?? "";

    if (!in_array($accion, ["login", "registro", "invitado"], true)) {

        responderErrorAuth("La acción solicitada no es válida.", 400);

    }


    /*
     * ======================================================
     * VALIDAR CAPTCHA (ANTES DE TOCAR LA BASE DE DATOS)
     * ======================================================
     * El invitado no lo necesita: no toca la BD y solo
     * obtiene acceso al dashboard.
     */

    if ($accion !== "invitado" && !Captcha::validar($_POST["captcha"] ?? "")) {

        responderErrorAuth("El código de verificación es incorrecto o expiró.", 400);

    }

    $controlador = new AuthController();


    /*
     * ======================================================
     * INVITADO / REGISTRAR CUENTA DE MEDICO
     * ======================================================
     */

    if ($accion === "invitado") {

        $resultado = $controlador->iniciarSesionInvitado();

    } elseif ($accion === "registro") {

        $resultado = $controlador->registrarMedico(
            $_POST["idMedico"] ?? "",
            $_POST["password"] ?? "",
            $_POST["confirmacion"] ?? ""
        );

        responderAuth($resultado, $resultado["exito"] ? 201 : 400);

    }


    /*
     * ======================================================
     * INICIAR SESION
     * ======================================================
     */

    if ($accion === "login") {

        $resultado = $controlador->iniciarSesion(
            $_POST["usuario"] ?? "",
            $_POST["password"] ?? ""
        );

    }

    if ($resultado["exito"] === false) {

        responderAuth($resultado, 401);

    }


    /*
     * ======================================================
     * GUARDAR EL JWT EN UNA COOKIE SEGURA
     * ======================================================
     * HttpOnly  -> JavaScript no puede leerla (protege de XSS).
     * SameSite  -> el navegador no la envía desde otros sitios (CSRF).
     * Secure    -> solo por HTTPS cuando el sitio lo use.
     */

    $esHttps = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

    setcookie(ConfigSeguridad::COOKIE_TOKEN, $resultado["token"], [
        "expires" => time() + ($resultado["duracion"] ?? ConfigSeguridad::INACTIVIDAD_SEGUNDOS),
        "path" => "/",
        "secure" => $esHttps,
        "httponly" => true,
        "samesite" => "Strict"
    ]);

    // Nuevo ID de sesión al iniciar sesión (evita fijación de sesión).
    if (session_status() === PHP_SESSION_ACTIVE) {

        session_regenerate_id(true);

    }

    // El token NO se devuelve en el JSON: solo vive en la cookie.
    unset($resultado["token"], $resultado["duracion"]);

    responderAuth($resultado);

} catch (Throwable $error) {

    error_log("[WellmeadowsHospital] " . $error->getMessage());

    responderErrorAuth("Ocurrió un error inesperado en el servidor. Intente de nuevo.", 500);

}

?>
