<?php

/*
 * ==========================================================
 * API CAPTCHA
 * ==========================================================
 * Método: GET      Público
 * Regresa la imagen en Base64 y un "captchaToken". La app
 * muestra la imagen y después manda captchaToken + las letras
 * que escribió el usuario (login, registro y consulta de cita).
 * Cada captcha es de UN SOLO USO y vence en 5 minutos.
 */

require_once __DIR__ . "/api_comun.php";
require_once __DIR__ . "/../backend/seguridad/CaptchaApi.php";

permitirMetodo("GET");

responder(["exito" => true] + (new CaptchaApi())->generar());

?>
