<?php

/*
 * ==========================================================
 * API CONSULTAR CITA (PACIENTE / INVITADO)
 * ==========================================================
 * Método: POST     Roles: admin, medico, invitado
 * JSON: {"numCita": 1, "nombre": "...", "primerApellido": "...",
 *        "segundoApellido": "...", "fechaNacimiento": "AAAA-MM-DD",
 *        "captchaToken": "...", "captcha": "AB3CD"}
 * Contra fuerza bruta: captcha de un solo uso y, tras 5 fallos
 * desde la misma IP, 10 minutos de bloqueo (igual que la web).
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/DashboardController.php";
require_once __DIR__ . "/../backend/seguridad/CaptchaApi.php";
require_once __DIR__ . "/../backend/factories/RepositoryFactory.php";

permitirMetodo("POST");

requerirToken(["admin", "medico", "invitado"]);

$intentos = RepositoryFactory::crearIntentoCitaRepository();

$ip = substr($_SERVER["REMOTE_ADDR"] ?? "0.0.0.0", 0, 45);

$segundos = $intentos->segundosBloqueo($ip);

if ($segundos > 0) {

    responderError("Demasiados intentos fallidos. Espere " . ceil($segundos / 60) . " minuto(s) e intente de nuevo.", 429, ["reintentarEn" => $segundos]);

}

$datos = leerJson();

if (ConfigSeguridad::API_CAPTCHA_OBLIGATORIO
    && !(new CaptchaApi())->validar($datos["captchaToken"] ?? "", textoJson($datos, "captcha"))) {

    responderError("El código de verificación es incorrecto o expiró. Solicite uno nuevo.", 400, ["captchaInvalido" => true]);

}

$resultado = (new DashboardController())->consultarCitaPaciente($datos);

if (!empty($resultado["sinCoincidencia"])) {

    $intentos->registrarFallo($ip, 5, 10);

    responderError($resultado["mensaje"], 404);

}

if ($resultado["exito"]) {

    $intentos->reiniciar($ip);

}

responderResultado($resultado);

?>
