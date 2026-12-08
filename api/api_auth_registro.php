<?php

/*
 * ==========================================================
 * API REGISTRO (CREAR CUENTA DE MEDICO EN LA TABLA USUARIOS)
 * ==========================================================
 * Método: POST     Público
 * JSON: {"idMedico": "1", "password": "...", "confirmacion": "...",
 *        "captchaToken": "...", "captcha": "AB3CD"}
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

$resultado = (new AuthController())->registrarMedico(
    textoJson($datos, "idMedico"),
    textoJson($datos, "password"),
    textoJson($datos, "confirmacion")
);

unset($resultado["redireccion"]);

responderResultado($resultado, 201);

?>
