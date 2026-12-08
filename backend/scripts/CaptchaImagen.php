<?php

/*
 * ==========================================================
 * DEVUELVE UNA IMAGEN CAPTCHA NUEVA
 * ==========================================================
 * Se usa como: <img src="../backend/scripts/CaptchaImagen.php">
 */

ini_set("display_errors", 0);

require_once __DIR__ . "/../seguridad/Captcha.php";

Captcha::generarImagen();

?>
