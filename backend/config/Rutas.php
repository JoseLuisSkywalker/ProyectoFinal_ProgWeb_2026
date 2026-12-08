<?php

/*
 * ==========================================================
 * RUTAS (PRETTY URLS)
 * ==========================================================
 * Genera direcciones absolutas que funcionan igual en local
 * (http://localhost:81/ProyectoFinal/medicos) y en el hosting
 * (https://tu-dominio.com/medicos), sin escribir la carpeta a
 * mano.
 *
 *   Rutas::url("medicos")          -> /ProyectoFinal/medicos
 *   Rutas::url("medicos/editar/5") -> /ProyectoFinal/medicos/editar/5
 *   Rutas::url("frontend/")        -> /ProyectoFinal/frontend/
 *
 * La raíz se calcula a partir del script que se está
 * ejecutando, que siempre vive en /frontend/ o en /backend/.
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
