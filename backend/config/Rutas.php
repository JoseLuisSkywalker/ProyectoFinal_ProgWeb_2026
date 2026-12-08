<?php

/*
 * ==========================================================
 * RUTAS (PRETTY URLS)
 * ==========================================================
 */

class Rutas {

    public static function raiz(): string {

        $script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "/");

        foreach (["/frontend/", "/backend/"] as $carpeta) {

            $posicion = strrpos($script, $carpeta);

            if ($posicion !== false) {

                return substr($script, 0, $posicion) . "/";

            }

        }

        return rtrim(dirname($script), "/") . "/";

    }

    public static function url(string $ruta = ""): string {

        return self::raiz() . ltrim($ruta, "/");

    }

}

?>
