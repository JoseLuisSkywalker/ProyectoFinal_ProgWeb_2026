<?php

/*
 * ==========================================================
 * FUNCIONES COMUNES DE LAS APIS (ANDROID)
 * ==========================================================
 * Cada archivo api_*.php hace UNA operación (como en el
 * ejemplo de clase) e incluye este archivo para no repetir:
 *
 *   - permitirMetodo("POST")      -> 405 si llega otro método
 *   - leerJson()                  -> cuerpo JSON como arreglo
 *   - requerirToken(["admin"])    -> valida "Authorization: Bearer"
 *   - responder($datos, 200)      -> imprime el JSON y termina
 *   - responderResultado($r, 201) -> elige el código HTTP según
 *                                    la respuesta del controlador
 *
 * Las APIs NO tienen SQL: llaman a los controladores que ya usa
 * la página web, así se respeta el recorrido del proyecto:
 *
 *   Android -> api_*.php -> Controlador -> Interfaz -> Repositorio
 *           -> ConexionBD (PDO Singleton) -> Base de datos
 */

ini_set("display_errors", 0);

ini_set("display_startup_errors", 0);

ini_set("log_errors", 1);

error_reporting(E_ALL);

require_once __DIR__ . "/../backend/config/ConfigSeguridad.php";
require_once __DIR__ . "/../backend/seguridad/AutenticacionApi.php";

header("Content-Type: application/json; charset=UTF-8");

header("Cache-Control: no-store");

header("Access-Control-Allow-Origin: *");

header("Access-Control-Allow-Headers: Content-Type, Authorization");

header("Access-Control-Expose-Headers: X-Token-Renovado");


/*
 * ==========================================================
 * SI OCURRE UN ERROR NO CONTROLADO, SIEMPRE SE RESPONDE JSON
 * ==========================================================
 */

set_exception_handler(function (Throwable $error) {

    error_log("[WellmeadowsHospital API] " . $error->getMessage());

    // RuntimeException trae mensajes preparados por ManejadorErroresBD.
    $mensaje = $error instanceof RuntimeException && !($error instanceof PDOException)
        ? $error->getMessage()
        : "Ocurrió un error inesperado en el servidor. Intente de nuevo.";

    responderError($mensaje, 500);

});


/*
 * ==========================================================
 * RESPONDER Y TERMINAR
 * ==========================================================
 */

function responder($datos, $codigoHttp = 200) {

    http_response_code($codigoHttp);

    echo json_encode(convertirNumeros($datos), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);

    exit;

}

function responderError($mensaje, $codigoHttp, $extra = []) {

    responder(["exito" => false, "error" => true, "codigo" => $codigoHttp, "mensaje" => $mensaje] + $extra, $codigoHttp);

}


/*
 * ==========================================================
 * RESPONDER EL RESULTADO DE UN CONTROLADOR
 * ==========================================================
 * Los controladores regresan ["exito" => bool, "mensaje" => ...]
 *   exito          -> 200 o 201
 *   conflicto      -> 409 (otro usuario modificó el registro)
 *   "Ya existe..." -> 409 (registro duplicado u horario ocupado)
 *   "no existe"    -> 404
 *   otro error     -> 400 (datos inválidos)
 */

function responderResultado($resultado, $codigoExito = 200, $extraError = []) {

    if (!empty($resultado["exito"])) {

        responder($resultado, $codigoExito);

    }

    $mensaje = $resultado["mensaje"] ?? "No se pudo completar la operación.";

    unset($resultado["exito"], $resultado["mensaje"]);

    if (!empty($resultado["conflicto"])) {

        responderError($mensaje, 409, $resultado + $extraError);

    }

    if (stripos($mensaje, "Ya existe") === 0 || stripos($mensaje, "ya tiene una") !== false) {

        responderError($mensaje, 409, $resultado + ["duplicado" => true]);

    }

    responderError($mensaje, stripos($mensaje, "no existe") !== false ? 404 : 400, $resultado);

}


/*
 * ==========================================================
 * SOLO SE PERMITE UN METODO HTTP
 * ==========================================================
 * Si un proxy bloquea PUT o DELETE, Android puede mandar POST
 * con el encabezado "X-HTTP-Method-Override: PUT".
 */

function permitirMetodo($metodoPermitido) {

    $metodo = $_SERVER["REQUEST_METHOD"] ?? "GET";

    if ($metodo === "OPTIONS") {

        http_response_code(204);

        exit;

    }

    if ($metodo === "POST" && isset($_SERVER["HTTP_X_HTTP_METHOD_OVERRIDE"])) {

        $metodo = strtoupper($_SERVER["HTTP_X_HTTP_METHOD_OVERRIDE"]);

    }

    if ($metodo !== $metodoPermitido) {

        header("Allow: " . $metodoPermitido);

        responderError("Este servicio solo acepta peticiones $metodoPermitido.", 405);

    }

}


/*
 * ==========================================================
 * LEER LA CADENA JSON DEL CUERPO
 * ==========================================================
 */

function leerJson() {

    $crudo = file_get_contents("php://input");

    if (trim((string) $crudo) === "") {

        return [];

    }

    $datos = json_decode($crudo, true);

    if (!is_array($datos)) {

        responderError("No hay una cadena JSON válida en la petición.", 400);

    }

    return $datos;

}


/*
 * Texto de un campo del JSON ("usuario": 5 -> "5").
 */
function textoJson($datos, $clave) {

    $valor = $datos[$clave] ?? "";

    return is_scalar($valor) && !is_bool($valor) ? (string) $valor : "";

}


/*
 * ==========================================================
 * VERIFICAR TOKEN JWT Y ROL
 * ==========================================================
 * Android manda:  Authorization: Bearer <token>
 * Si es válido, la respuesta trae el encabezado
 * "X-Token-Renovado" con un token nuevo de 15 minutos
 * (cierre por inactividad). Regresa los datos del usuario.
 */

function requerirToken($rolesPermitidos) {

    global $autenticacionApi;

    $autenticacionApi = new AutenticacionApi();

    $usuario = $autenticacionApi->usuarioDelToken(AutenticacionApi::tokenDeLaPeticion());

    if ($usuario === null) {

        responderError("Su sesión expiró o el token no es válido. Inicie sesión de nuevo.", 401, ["sesionExpirada" => true]);

    }

    if (!in_array($usuario["rol"], $rolesPermitidos, true)) {

        responderError("No tiene permiso para realizar esta acción.", 403);

    }

    $renovado = $autenticacionApi->tokenRenovado();

    if ($renovado !== null) {

        header("X-Token-Renovado: " . $renovado["token"]);

    }

    return $usuario;

}


/*
 * ==========================================================
 * ID QUE LLEGA EN LA URL (?id=5) O EN EL JSON
 * ==========================================================
 */

function idDeLaPeticion($claveJson, $datos = []) {

    return $_GET["id"] ?? $datos[$claveJson] ?? $datos["id"] ?? "";

}


/*
 * ==========================================================
 * NUMEROS REALES EN EL JSON
 * ==========================================================
 * PDO regresa "5" (texto). Android recibe 5 (número).
 * El teléfono se queda como texto.
 */

function convertirNumeros($valor, $clave = null) {

    $enteros = ["idMedico", "idPaciente", "numCita", "idUsuario", "numeroDepartamento",
        "numeroDomicilio", "version", "edadPaciente", "totalMedicos", "totalPacientes",
        "totalCitas", "citasHoy", "citasPendientes", "movimientosHoy",
        "segundosTranscurridos", "eliminados", "expiraEn", "codigo", "total"];

    if (is_array($valor)) {

        foreach ($valor as $k => $v) {

            $valor[$k] = convertirNumeros($v, is_string($k) ? $k : null);

        }

        return $valor;

    }

    if ($clave !== null && is_string($valor) && is_numeric($valor)) {

        if (in_array($clave, $enteros, true)) {

            return (int) $valor;

        }

        if ($clave === "edadPromedio") {

            return (float) $valor;

        }

    }

    if ($clave === "pendiente" && $valor !== null) {

        return (bool) $valor;

    }

    return $valor;

}

?>
