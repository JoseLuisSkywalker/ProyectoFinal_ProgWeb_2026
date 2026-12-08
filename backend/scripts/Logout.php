<?php

/*
 * ==========================================================
 * CERRAR SESION
 * ==========================================================
 */

ini_set("display_errors", 0);

require_once __DIR__ . "/../seguridad/Autenticacion.php";

if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {

    http_response_code(405);

    header("Allow: POST");

    exit;

}

try {

    Autenticacion::cerrarSesion();

} catch (Throwable $error) {

    error_log("[WellmeadowsHospital] " . $error->getMessage());

}

header("Location: " . Rutas::url("login"));

exit;

?>
