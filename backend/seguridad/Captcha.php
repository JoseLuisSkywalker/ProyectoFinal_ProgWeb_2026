<?php

/*
 * ==========================================================
 * CAPTCHA PROPIO (SIN SERVICIOS EXTERNOS)
 * ==========================================================
 * - Genera un código aleatorio de 5 caracteres.
 * - Lo guarda en la sesión de PHP (nunca se envía al navegador
 *   como texto, solo como imagen).
 * - Es de UN SOLO USO: se borra al validarlo, sea correcto o no.
 * - Expira en 5 minutos.
 *
 * Usa la extensión GD para dibujar un PNG. Si el servidor no
 * tiene GD, dibuja un SVG equivalente para no romper la página.
 *
 * Responsabilidad única: generar y validar el CAPTCHA.
 */

class Captcha {

    private const CLAVE_SESION = "captcha";

    private const LONGITUD = 5;

    private const SEGUNDOS_VALIDEZ = 300;

    // Sin caracteres que se confunden (0/O, 1/I/L).
    private const ALFABETO = "ABCDEFGHJKMNPQRSTUVWXYZ23456789";


    /*
     * ==========================================================
     * INICIAR LA SESION DE PHP CON COOKIE SEGURA
     * ==========================================================
     */

    public static function iniciarSesion(): void {

        if (session_status() === PHP_SESSION_ACTIVE) {

            return;

        }

        $esHttps = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

        session_name("WHSESION");

        session_set_cookie_params([
            "lifetime" => 0,
            "path" => "/",
            "secure" => $esHttps,
            "httponly" => true,
            "samesite" => "Strict"
        ]);

        session_start();

    }


    /*
     * ==========================================================
     * GENERAR NUEVO CODIGO Y ENVIAR LA IMAGEN
     * ==========================================================
     */

    public static function generarImagen(): void {

        self::iniciarSesion();

        $codigo = self::generarCodigo();

        $_SESSION[self::CLAVE_SESION] = [
            "codigo" => $codigo,
            "expira" => time() + self::SEGUNDOS_VALIDEZ
        ];

        header("Cache-Control: no-store, no-cache, must-revalidate");

        $imagen = self::dibujar($codigo);

        header("Content-Type: " . $imagen["tipo"]);

        echo $imagen["contenido"];

    }


    /*
     * ==========================================================
     * GENERAR UN CODIGO ALEATORIO (USADO TAMBIEN POR LA API)
     * ==========================================================
     */

    public static function generarCodigo(): string {

        $codigo = "";

        for ($i = 0; $i < self::LONGITUD; $i++) {

            $codigo .= self::ALFABETO[random_int(0, strlen(self::ALFABETO) - 1)];

        }

        return $codigo;

    }


    /*
     * ==========================================================
     * DIBUJAR EL CODIGO Y REGRESAR LA IMAGEN EN MEMORIA
     * ==========================================================
     * Regresa ["tipo" => "image/png", "contenido" => bytes].
     * La web la envía tal cual; la API la manda en Base64.
     */

    public static function dibujar(string $codigo): array {

        ob_start();

        if (function_exists("imagecreatetruecolor")) {

            self::dibujarPng($codigo);

            $tipo = "image/png";

        } else {

            self::dibujarSvg($codigo);

            $tipo = "image/svg+xml";

        }

        return ["tipo" => $tipo, "contenido" => (string) ob_get_clean()];

    }


    /*
     * ==========================================================
     * VALIDAR LA RESPUESTA DEL USUARIO (UN SOLO USO)
     * ==========================================================
     * La sesión de PHP bloquea peticiones simultáneas del mismo
     * usuario, así que el mismo código no puede usarse dos veces
     * en paralelo (evita race condition).
     */

    public static function validar($respuesta): bool {

        self::iniciarSesion();

        $guardado = $_SESSION[self::CLAVE_SESION] ?? null;

        unset($_SESSION[self::CLAVE_SESION]);

        if (!is_array($guardado) || !is_string($respuesta)) {

            return false;

        }

        if ($guardado["expira"] < time()) {

            return false;

        }

        $respuesta = strtoupper(trim($respuesta));

        return hash_equals($guardado["codigo"], $respuesta);

    }


    /*
     * ==========================================================
     * DIBUJO CON GD (PNG)
     * ==========================================================
     */

    private static function dibujarPng(string $codigo): void {

        $ancho = 170;

        $alto = 56;

        $imagen = imagecreatetruecolor($ancho, $alto);

        $fondo = imagecolorallocate($imagen, 238, 245, 242);

        imagefilledrectangle($imagen, 0, 0, $ancho, $alto, $fondo);

        // Líneas de ruido.
        for ($i = 0; $i < 7; $i++) {

            $color = imagecolorallocate($imagen, random_int(120, 200), random_int(150, 210), random_int(140, 200));

            imageline($imagen, random_int(0, $ancho), random_int(0, $alto), random_int(0, $ancho), random_int(0, $alto), $color);

        }

        // Puntos de ruido.
        for ($i = 0; $i < 250; $i++) {

            $color = imagecolorallocate($imagen, random_int(100, 220), random_int(100, 220), random_int(100, 220));

            imagesetpixel($imagen, random_int(0, $ancho - 1), random_int(0, $alto - 1), $color);

        }

        // Cada letra se dibuja pequeña, se agranda y se rota.
        $x = 10;

        for ($i = 0; $i < strlen($codigo); $i++) {

            $letra = imagecreatetruecolor(12, 16);

            $transparente = imagecolorallocate($letra, 238, 245, 242);

            imagefill($letra, 0, 0, $transparente);

            $tinta = imagecolorallocate($letra, random_int(10, 40), random_int(60, 110), random_int(50, 90));

            imagestring($letra, 5, 2, 0, $codigo[$i], $tinta);

            $grande = imagecreatetruecolor(27, 36);

            imagecopyresized($grande, $letra, 0, 0, 0, 0, 27, 36, 12, 16);

            $rotada = imagerotate($grande, random_int(-25, 25), $transparente);

            imagecolortransparent($rotada, imagecolorat($rotada, 0, 0));

            imagecopy($imagen, $rotada, $x, random_int(2, 12), 0, 0, imagesx($rotada), imagesy($rotada));

            $x += 30;

        }

        imagepng($imagen);

    }


    /*
     * ==========================================================
     * DIBUJO ALTERNATIVO SIN GD (SVG)
     * ==========================================================
     */

    private static function dibujarSvg(string $codigo): void {

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="170" height="56">'
             . '<rect width="170" height="56" fill="#eef5f2"/>';

        for ($i = 0; $i < 7; $i++) {

            $svg .= sprintf(
                '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="#9cc5b6" stroke-width="1.5"/>',
                random_int(0, 170), random_int(0, 56), random_int(0, 170), random_int(0, 56)
            );

        }

        for ($i = 0; $i < strlen($codigo); $i++) {

            $x = 14 + $i * 30;

            $y = random_int(34, 44);

            $svg .= sprintf(
                '<text x="%d" y="%d" font-family="monospace" font-size="30" font-weight="bold" fill="#1d4d42" transform="rotate(%d %d %d)">%s</text>',
                $x, $y, random_int(-25, 25), $x, $y, $codigo[$i]
            );

        }

        $svg .= '</svg>';

        echo $svg;

    }

}

?>
