<?php

require_once __DIR__ . "/../config/ConfigSeguridad.php";
require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/UsuarioRepositoryInterface.php";
require_once __DIR__ . "/TokenJWT.php";

/*
 * ==========================================================
 * AUTENTICACION DE LA API (ANDROID): "Authorization: Bearer"
 * ==========================================================
 * Mismas reglas que Autenticacion (web), pero el JWT llega en
 * el encabezado HTTP en vez de una cookie:
 *
 *   Authorization: Bearer eyJhbGciOiJIUzI1NiIs...
 *
 *   1. Verifica firma, emisor y expiración del token.
 *   2. Duración máxima de la sesión: 2 horas desde el login.
 *   3. Consulta al usuario en la BD y compara versionToken
 *      (si cerró sesión, el token ya no sirve).
 *   4. El rol se toma de la BD, no del token.
 *   5. CIERRE POR INACTIVIDAD: cada petición válida regresa un
 *      token nuevo en el encabezado "X-Token-Renovado" que vence
 *      en 15 minutos. Android debe guardarlo y usarlo en la
 *      siguiente petición.
 */

class AutenticacionApi {

    public const ENCABEZADO_RENOVADO = "X-Token-Renovado";

    private UsuarioRepositoryInterface $usuarioRepository;

    private ?array $carga = null;


    public function __construct(?UsuarioRepositoryInterface $usuarioRepository = null) {

        $this->usuarioRepository = $usuarioRepository
            ?? RepositoryFactory::crearUsuarioRepository();

    }


    /*
     * ==========================================================
     * LEER EL TOKEN DEL ENCABEZADO AUTHORIZATION
     * ==========================================================
     * Apache a veces no pasa "Authorization" a PHP; por eso se
     * revisan varias variables (el .htaccess de /api lo copia a
     * HTTP_AUTHORIZATION). Como respaldo se acepta "X-Auth-Token".
     */

    public static function tokenDeLaPeticion(): ?string {

        $encabezado = $_SERVER["HTTP_AUTHORIZATION"]
            ?? $_SERVER["REDIRECT_HTTP_AUTHORIZATION"]
            ?? null;

        if ($encabezado === null && function_exists("getallheaders")) {

            foreach (getallheaders() as $nombre => $valor) {

                if (strcasecmp($nombre, "Authorization") === 0) {

                    $encabezado = $valor;

                    break;

                }

            }

        }

        if (is_string($encabezado) && preg_match('/^\s*Bearer\s+(\S+)\s*$/i', $encabezado, $partes)) {

            return $partes[1];

        }

        $alterno = $_SERVER["HTTP_X_AUTH_TOKEN"] ?? null;

        return is_string($alterno) && $alterno !== "" ? trim($alterno) : null;

    }


    /*
     * ==========================================================
     * USUARIO DEL TOKEN (O NULL SI NO ES VALIDO)
     * ==========================================================
     */

    public function usuarioDelToken(?string $token): ?array {

        $this->carga = null;

        $carga = TokenJWT::verificar($token);

        // Un captchaToken u otro tipo de token no sirve para entrar.
        if ($carga === null || ($carga["typ"] ?? "acceso") !== "acceso" || !isset($carga["rol"])) {

            return null;

        }

        if (time() - (int) ($carga["ini"] ?? 0) > ConfigSeguridad::JWT_DURACION_SEGUNDOS) {

            return null;

        }

        if ($carga["rol"] === "invitado") {

            $this->carga = $carga;

            return [
                "idUsuario" => null,
                "usuario" => "invitado",
                "rol" => "invitado",
                "idMedico" => null
            ];

        }

        if (!isset($carga["sub"], $carga["ver"])) {

            return null;

        }

        $usuario = $this->usuarioRepository->obtenerPorId((int) $carga["sub"]);

        if (!$usuario || (int) $usuario["versionToken"] !== (int) $carga["ver"]) {

            return null;

        }

        $this->carga = $carga;

        return [
            "idUsuario" => (int) $usuario["idUsuario"],
            "usuario" => $usuario["usuario"],
            "rol" => $usuario["rol"],
            "idMedico" => $usuario["idMedico"] !== null ? (int) $usuario["idMedico"] : null
        ];

    }


    /*
     * ==========================================================
     * TOKEN NUEVO CON 15 MINUTOS MAS (CONSERVA "ini")
     * ==========================================================
     * No pasa de las 2 horas máximas de la sesión.
     */

    public function tokenRenovado(): ?array {

        if ($this->carga === null) {

            return null;

        }

        $datos = array_intersect_key($this->carga, array_flip(["sub", "rol", "idMedico", "ver", "ini"]));

        $datos["typ"] = "acceso";

        $restante = ConfigSeguridad::JWT_DURACION_SEGUNDOS - (time() - (int) $this->carga["ini"]);

        $duracion = max(1, min(self::duracionPorRol($this->carga["rol"]), $restante));

        return ["token" => TokenJWT::generar($datos, $duracion), "expiraEn" => $duracion];

    }


    /*
     * ==========================================================
     * CERRAR SESION: INVALIDA TODOS LOS TOKENS DEL USUARIO
     * ==========================================================
     */

    public function cerrarSesion(array $usuario): void {

        if ($usuario["rol"] !== "invitado" && $usuario["idUsuario"] !== null) {

            $this->usuarioRepository->incrementarVersionToken($usuario["idUsuario"]);

        }

        $this->carga = null;

    }


    public static function duracionPorRol(string $rol): int {

        return $rol === "invitado"
            ? min(ConfigSeguridad::JWT_DURACION_INVITADO, ConfigSeguridad::INACTIVIDAD_SEGUNDOS)
            : ConfigSeguridad::INACTIVIDAD_SEGUNDOS;

    }

}

?>
