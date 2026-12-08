<?php

require_once __DIR__ . "/../config/ConfigSeguridad.php";
require_once __DIR__ . "/../config/Rutas.php";
require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/TokenJWT.php";
require_once __DIR__ . "/Captcha.php";

/*
 * ==========================================================
 * AUTENTICACION Y AUTORIZACION POR ROL
 * ==========================================================
 */

class Autenticacion {

    private static $usuarioEnCache = false;


    /*
     * ==========================================================
     * USUARIO ACTUAL (O NULL SI NO HAY SESION VALIDA)
     * ==========================================================
     */

    public static function usuarioActual(): ?array {

        if (self::$usuarioEnCache !== false) {

            return self::$usuarioEnCache;

        }

        self::$usuarioEnCache = null;

        $carga = TokenJWT::verificar($_COOKIE[ConfigSeguridad::COOKIE_TOKEN] ?? null);

        if ($carga === null) {

            return null;

        }

       
        if (time() - (int) ($carga["ini"] ?? 0) > ConfigSeguridad::JWT_DURACION_SEGUNDOS) {

            return null;

        }

   
        if (($carga["rol"] ?? "") === "invitado") {

            self::$usuarioEnCache = [
                "idUsuario" => null,
                "usuario" => "invitado",
                "rol" => "invitado",
                "idMedico" => null
            ];

            self::renovarToken($carga);

            return self::$usuarioEnCache;

        }

        if (!isset($carga["sub"], $carga["ver"])) {

            return null;

        }

        $usuario = RepositoryFactory::crearUsuarioRepository()->obtenerPorId((int) $carga["sub"]);

        if (!$usuario || (int) $usuario["versionToken"] !== (int) $carga["ver"]) {

            return null;

        }

        self::$usuarioEnCache = [
            "idUsuario" => (int) $usuario["idUsuario"],
            "usuario" => $usuario["usuario"],
            "rol" => $usuario["rol"],
            "idMedico" => $usuario["idMedico"] !== null ? (int) $usuario["idMedico"] : null
        ];

        self::renovarToken($carga);

        return self::$usuarioEnCache;

    }


    /*
     * ==========================================================
     * PROTEGER UNA VISTA (PAGINA PHP)
     * ==========================================================
     * 
     */

    public static function requerirVista(array $rolesPermitidos): array {

        Captcha::iniciarSesion();

        
        header("Cache-Control: no-store, no-cache, must-revalidate");

        header("X-Frame-Options: DENY");

        $usuario = self::usuarioActual();

        if ($usuario === null) {

            self::borrarCookie();

            header("Location: " . Rutas::url("login"));

            exit;

        }

        if (!in_array($usuario["rol"], $rolesPermitidos, true)) {

            header("Location: " . Rutas::url("dashboard?acceso=denegado"));

            exit;

        }

        return $usuario;

    }


    /*
     * ==========================================================
     * PROTEGER UN SCRIPT AJAX (RESPUESTA JSON)
     * ==========================================================
     */

    public static function requerirApi(array $rolesPermitidos): array {

        $usuario = self::usuarioActual();

        if ($usuario === null) {

            self::responderJson(401, "Su sesión expiró. Inicie sesión de nuevo.");

        }

        if (!in_array($usuario["rol"], $rolesPermitidos, true)) {

            self::responderJson(403, "No tiene permiso para realizar esta acción.");

        }

        return $usuario;

    }


    /*
     * ==========================================================
     * VERIFICAR UN ROL DENTRO DE UNA PAGINA YA PROTEGIDA
     * ==========================================================
     */

    public static function esAdmin(): bool {

        $usuario = self::usuarioActual();

        return $usuario !== null && $usuario["rol"] === "admin";

    }


    /*
     * ==========================================================
     * CERRAR SESION
     * ==========================================================
     */

    public static function cerrarSesion(): void {

        $usuario = self::usuarioActual();

        if ($usuario !== null && $usuario["rol"] !== "invitado") {

            RepositoryFactory::crearUsuarioRepository()->incrementarVersionToken($usuario["idUsuario"]);

        }

        self::borrarCookie();

        Captcha::iniciarSesion();

        $_SESSION = [];

        session_destroy();

        self::$usuarioEnCache = false;

    }


    /*
     * ==========================================================
     * UTILIDADES PRIVADAS
     * ==========================================================
     */

  
    private static function renovarToken(array $carga): void {

        if (headers_sent()) {

            return;

        }

        $datos = array_intersect_key($carga, array_flip(["sub", "rol", "idMedico", "ver", "ini"]));

        $esHttps = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

        setcookie(ConfigSeguridad::COOKIE_TOKEN, TokenJWT::generar($datos), [
            "expires" => time() + ConfigSeguridad::INACTIVIDAD_SEGUNDOS,
            "path" => "/",
            "secure" => $esHttps,
            "httponly" => true,
            "samesite" => "Strict"
        ]);

    }

    private static function borrarCookie(): void {

        if (!isset($_COOKIE[ConfigSeguridad::COOKIE_TOKEN])) {

            return;

        }

        $esHttps = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

        setcookie(ConfigSeguridad::COOKIE_TOKEN, "", [
            "expires" => time() - 3600,
            "path" => "/",
            "secure" => $esHttps,
            "httponly" => true,
            "samesite" => "Strict"
        ]);

    }

    private static function responderJson(int $codigoHttp, string $mensaje): void {

        http_response_code($codigoHttp);

        header("Content-Type: application/json; charset=UTF-8");

        echo json_encode([
            "exito" => false,
            "error" => true,
            "sesionExpirada" => $codigoHttp === 401,
            "mensaje" => $mensaje
        ], JSON_UNESCAPED_UNICODE);

        exit;

    }

}

?>
