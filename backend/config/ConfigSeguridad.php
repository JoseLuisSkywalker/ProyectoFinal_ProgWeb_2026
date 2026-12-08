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

    public const JWT_SECRETO = "fb64f468d5528f95dc2288a3d7e479c6595a223f7178787551c10a1ccf6e9627";

    public const JWT_EMISOR = "WellmeadowsHospital";

    public const JWT_DURACION_SEGUNDOS = 7200;      // duración MÁXIMA de una sesión (2 horas)

    public const INACTIVIDAD_SEGUNDOS = 900;        // se cierra tras 15 min sin actividad

    public const COOKIE_TOKEN = "wh_token";

    public const MAX_INTENTOS = 5;

    public const MINUTOS_BLOQUEO = 15;

    public const PASSWORD_MIN = 8;

    public const PASSWORD_MAX = 72;                 // límite de bcrypt

}

?>
