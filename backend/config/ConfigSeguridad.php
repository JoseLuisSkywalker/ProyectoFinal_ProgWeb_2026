<?php

/*
 * ==========================================================
 * CONFIGURACION DE SEGURIDAD
 * ==========================================================
 * Valores centralizados para JWT, cookies y bloqueo por
 * intentos fallidos.
 *
 * IMPORTANTE: cambie JWT_SECRETO por una clave aleatoria.
 * Para generarla ejecute en una terminal:
 *
 *   C:\xampp\php\php.exe -r "echo bin2hex(random_bytes(32));"
 *
 * y pegue el resultado (64 caracteres) abajo.
 */

class ConfigSeguridad {

    public const JWT_SECRETO = "e3e34d44d952d0472d90e36c83965ab8b9e66914265eac6c8f74b0eb3b8b3173";

    public const JWT_EMISOR = "WellmeadowsHospital";

    public const JWT_DURACION_SEGUNDOS = 7200;      // 2 horas (duración máxima de una sesión)

    public const INACTIVIDAD_SEGUNDOS = 900;        // 15 minutos sin actividad -> el token vence

    public const JWT_DURACION_INVITADO = 1800;      // 30 minutos

    public const COOKIE_TOKEN = "wh_token";

    public const MAX_INTENTOS = 5;

    public const MINUTOS_BLOQUEO = 15;

    public const PASSWORD_MIN = 8;

    public const PASSWORD_MAX = 72;                 // límite de bcrypt


    /*
     * ------------------------------------------------------
     * API REST PARA ANDROID
     * ------------------------------------------------------
     */

    public const API_VERSION = "1.0";

    public const API_CAPTCHA_OBLIGATORIO = true;    // login, registro y consulta de cita

    public const API_CAPTCHA_SEGUNDOS = 300;        // 5 minutos para resolverlo

    public const API_CORS_ORIGEN = "*";             // Android no usa CORS; sirve para probar desde un navegador

}

?>
