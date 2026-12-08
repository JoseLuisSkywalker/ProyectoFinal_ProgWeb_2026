<?php

require_once __DIR__ . "/../config/ConfigSeguridad.php";
require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/CaptchaRepositoryInterface.php";
require_once __DIR__ . "/Captcha.php";
require_once __DIR__ . "/TokenJWT.php";

/*
 * ==========================================================
 * CAPTCHA PARA LA API (ANDROID, SIN SESION DE PHP)
 * ==========================================================
 * La web guarda el código en $_SESSION. Android no maneja la
 * cookie de sesión, así que aquí el servidor no guarda nada al
 * generar el captcha:
 *
 *   1. GET /auth/captcha regresa la imagen en Base64 y un
 *      "captchaToken" (JWT firmado) que contiene un HMAC del
 *      código, nunca el código en texto.
 *   2. La app muestra la imagen y envía captchaToken + lo que
 *      escribió el usuario.
 *   3. Se verifica la firma, la expiración (5 min) y el HMAC.
 *      Después el id del captcha se guarda en la tabla
 *      ApiCaptchasUsados: es de UN SOLO USO.
 *
 * Reutiliza el dibujo de la clase Captcha de la web.
 */

class CaptchaApi {

    private const TIPO = "captcha";

    private CaptchaRepositoryInterface $captchaRepository;


    public function __construct(?CaptchaRepositoryInterface $captchaRepository = null) {

        $this->captchaRepository = $captchaRepository
            ?? RepositoryFactory::crearCaptchaRepository();

    }


    /*
     * ==========================================================
     * GENERAR UN CAPTCHA NUEVO
     * ==========================================================
     */

    public function generar(): array {

        $codigo = Captcha::generarCodigo();

        $imagen = Captcha::dibujar($codigo);

        $token = TokenJWT::generar([
            "typ" => self::TIPO,
            "hc" => self::huella($codigo)
        ], ConfigSeguridad::API_CAPTCHA_SEGUNDOS);

        return [
            "captchaToken" => $token,
            "imagen" => "data:" . $imagen["tipo"] . ";base64," . base64_encode($imagen["contenido"]),
            "imagenBase64" => base64_encode($imagen["contenido"]),
            "formato" => $imagen["tipo"],
            "expiraEn" => ConfigSeguridad::API_CAPTCHA_SEGUNDOS
        ];

    }


    /*
     * ==========================================================
     * VALIDAR LA RESPUESTA (UN SOLO USO)
     * ==========================================================
     */

    public function validar($captchaToken, $respuesta): bool {

        if (!is_string($captchaToken) || !is_string($respuesta)) {

            return false;

        }

        $carga = TokenJWT::verificar($captchaToken);

        if ($carga === null || ($carga["typ"] ?? "") !== self::TIPO || !isset($carga["hc"], $carga["jti"])) {

            return false;

        }

        // Se "quema" antes de comparar: un intento por captcha,
        // sea correcto o no (igual que en la web).
        if (!$this->captchaRepository->marcarUsado($carga["jti"], $carga["exp"])) {

            return false;

        }

        // De vez en cuando se limpian los captchas viejos.
        if (random_int(1, 50) === 1) {

            $this->captchaRepository->depurarExpirados();

        }

        return hash_equals($carga["hc"], self::huella(strtoupper(trim($respuesta))));

    }


    private static function huella(string $codigo): string {

        return hash_hmac("sha256", "captcha|" . $codigo, ConfigSeguridad::JWT_SECRETO);

    }

}

?>
