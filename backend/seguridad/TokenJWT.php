<?php

require_once __DIR__ . "/../config/ConfigSeguridad.php";

/*
 * ==========================================================
 * TOKEN JWT (HS256) - IMPLEMENTACION PROPIA
 * ==========================================================
 * No requiere Composer. Solo usa funciones nativas de PHP:
 * hash_hmac, hash_equals, base64 y json.
 *
 * Responsabilidad única: generar y verificar tokens.
 * No sabe nada de usuarios, cookies ni base de datos.
 */

class TokenJWT {

    /*
     * ==========================================================
     * GENERAR TOKEN
     * ==========================================================
     */

    public static function generar(array $datos, int $duracion = ConfigSeguridad::INACTIVIDAD_SEGUNDOS): string {

        $secreto = self::secreto();

        $ahora = time();

        $encabezado = ["alg" => "HS256", "typ" => "JWT"];

        $carga = array_merge($datos, [
            "ini" => $datos["ini"] ?? $ahora,      // inicio de la sesión (no cambia al renovar)
            "iss" => ConfigSeguridad::JWT_EMISOR,
            "iat" => $ahora,
            "nbf" => $ahora,
            "exp" => $ahora + $duracion,
            "jti" => bin2hex(random_bytes(16))
        ]);

        $partes = [
            self::base64Url(json_encode($encabezado)),
            self::base64Url(json_encode($carga))
        ];

        $firma = hash_hmac("sha256", implode(".", $partes), $secreto, true);

        $partes[] = self::base64Url($firma);

        return implode(".", $partes);

    }


    /*
     * ==========================================================
     * VERIFICAR TOKEN
     * ==========================================================
     * Devuelve la carga (array) si el token es válido o
     * null si fue alterado, expiró o no es de este sistema.
     */

    public static function verificar(?string $token): ?array {

        if (!is_string($token) || substr_count($token, ".") !== 2) {

            return null;

        }

        [$encabezado64, $carga64, $firma64] = explode(".", $token);

        $encabezado = json_decode(self::decodificarBase64Url($encabezado64), true);

        // Solo se acepta HS256 (evita el ataque "alg: none").
        if (!is_array($encabezado) || ($encabezado["alg"] ?? "") !== "HS256") {

            return null;

        }

        $firmaEsperada = hash_hmac(
            "sha256",
            $encabezado64 . "." . $carga64,
            self::secreto(),
            true
        );

        // Comparación en tiempo constante.
        if (!hash_equals($firmaEsperada, self::decodificarBase64Url($firma64))) {

            return null;

        }

        $carga = json_decode(self::decodificarBase64Url($carga64), true);

        if (!is_array($carga)) {

            return null;

        }

        $ahora = time();

        if (($carga["iss"] ?? "") !== ConfigSeguridad::JWT_EMISOR
            || ($carga["nbf"] ?? PHP_INT_MAX) > $ahora
            || ($carga["exp"] ?? 0) < $ahora) {

            return null;

        }

        return $carga;

    }


    /*
     * ==========================================================
     * UTILIDADES PRIVADAS
     * ==========================================================
     */

    private static function secreto(): string {

        $secreto = ConfigSeguridad::JWT_SECRETO;

        if (strlen($secreto) < 32 || $secreto === "CAMBIAR_POR_CLAVE_ALEATORIA") {

            throw new RuntimeException(
                "Configure JWT_SECRETO en backend/config/ConfigSeguridad.php."
            );

        }

        return $secreto;

    }

    private static function base64Url(string $texto): string {

        return rtrim(strtr(base64_encode($texto), "+/", "-_"), "=");

    }

    private static function decodificarBase64Url(string $texto): string {

        $resto = strlen($texto) % 4;

        if ($resto > 0) {

            $texto .= str_repeat("=", 4 - $resto);

        }

        return (string) base64_decode(strtr($texto, "-_", "+/"), true);

    }

}

?>
