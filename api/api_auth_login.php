<?php

/*
 * ==========================================================
 * API LOGIN
 * ==========================================================
 * Método: POST     Público
 * JSON: {"usuario": "admin" | idMedico, "password": "...",
 *        "captchaToken": "...", "captcha": "AB3CD"}
 * Regresa el token JWT que Android manda después en
 * "Authorization: Bearer <token>".
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/controllers/AuthController.php";
require_once __DIR__ . "/../backend/seguridad/CaptchaApi.php";

permitirMetodo("POST");

$datos = leerJson();

if (ConfigSeguridad::API_CAPTCHA_OBLIGATORIO
    && !(new CaptchaApi())->validar($datos["captchaToken"] ?? "", textoJson($datos, "captcha"))) {

    responderError("El código de verificación es incorrecto o expiró. Solicite uno nuevo.", 400, ["captchaInvalido" => true]);

}

$resultado = (new AuthController())->iniciarSesion(textoJson($datos, "usuario"), textoJson($datos, "password"));

if (!$resultado["exito"]) {

    // 423 = cuenta bloqueada por intentos fallidos
    responderError($resultado["mensaje"], stripos($resultado["mensaje"], "intentos fallidos") !== false ? 423 : 401);

}

responder([
    "exito" => true,
    "mensaje" => $resultado["mensaje"],
    "token" => $resultado["token"],
    "expiraEn" => $resultado["duracion"],
    "usuario" => (new AutenticacionApi())->usuarioDelToken($resultado["token"])
]);

?>
