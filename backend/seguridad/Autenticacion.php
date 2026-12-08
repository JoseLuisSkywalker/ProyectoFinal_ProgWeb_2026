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
 * Es el "guardián" que se coloca al inicio de cada vista y de
 * cada script Ajax:
 *
 *   Vista: $usuarioActual = Autenticacion::requerirVista(["admin"]);
 *   Ajax:  $usuarioActual = Autenticacion::requerirApi(["admin", "medico"]);
 *
 * Pasos:
 *   1. Lee el JWT de la cookie HttpOnly y verifica la firma y
 *      la expiración.
 *   2. Consulta al usuario en la BD y compara versionToken. Si
 *      cerró sesión, la versión cambió y el token ya no sirve.
 *   3. Revisa que su rol esté entre los permitidos.
 *   4. CIERRE POR INACTIVIDAD: en cada petición válida emite un
 *      token nuevo que vence en 15 minutos. Si el usuario no hace
 *      nada durante 15 minutos, el token vence y debe volver a
 *      iniciar sesión. Además, ninguna sesión dura más de 2 horas
 *      en total, aunque haya actividad.
 *
 * El rol se toma de la BD (no del token), así que no se puede
 * falsificar ni queda desactualizado.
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

        // Duración máxima total de la sesión (aunque haya actividad).
        if (time() - (int) ($carga["ini"] ?? 0) > ConfigSeguridad::JWT_DURACION_SEGUNDOS) {

            return null;

        }

        // INVITADO (PACIENTES): no existe en la BD, solo en el token.
        // Su token dura poco y solo le da acceso al dashboard.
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
     * Sin sesión  -> regresa al login.
     * Sin permiso -> regresa al dashboard con aviso.
     * También inicia la sesión de PHP (mensajes toast).
     */

    public static function requerirVista(array $rolesPermitidos): array {

        Captcha::iniciarSesion();

        // Las páginas protegidas no se guardan en caché: al cerrar
        // sesión, el botón "Atrás" no vuelve a mostrarlas.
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
     * Sube versionToken en la BD: el JWT anterior queda inválido
     * aunque alguien lo haya copiado antes de cerrar sesión.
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

    /*
     * Emite un token nuevo con los mismos datos y 15 minutos más
     * de vida (conserva "ini", el inicio de la sesión).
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
