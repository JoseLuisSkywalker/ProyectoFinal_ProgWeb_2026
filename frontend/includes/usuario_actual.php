<?php

/*
 * ==========================================================
 * USUARIO QUE INICIO SESION (ENCABEZADO)
 * ==========================================================
 * Requiere $usuarioActual (lo entrega requerirVista()).
 */

$rolEncabezado = $usuarioActual["rol"] ?? "invitado";

$datosEncabezado = [
    "admin" => ["A", "Administrador", "Administrador del sistema"],
    "medico" => ["M", "Médico", "ID de médico: " . ($usuarioActual["idMedico"] ?? "")],
    "invitado" => ["I", "Invitado", "Acceso de pacientes"]
][$rolEncabezado];

?>

<div class="usuario">

    <div class="usuario-avatar">

        <?php echo $datosEncabezado[0]; ?>

    </div>

    <div>

        <strong><?php echo $datosEncabezado[1]; ?></strong>

        <span><?php echo htmlspecialchars($datosEncabezado[2], ENT_QUOTES, "UTF-8"); ?></span>

    </div>

</div>

<script>

    /*
     * CIERRE POR INACTIVIDAD EN EL NAVEGADOR
     * Si la página queda abierta sin actividad, al cumplirse el
     * tiempo se regresa al login (el servidor ya habrá invalidado
     * el token). Cada petición Ajax reinicia el contador, igual que
     * en el servidor.
     */
    (function () {

        const SEGUNDOS_INACTIVIDAD = <?php echo (int) ConfigSeguridad::INACTIVIDAD_SEGUNDOS; ?>;

        let temporizador = null;

        function reiniciarTemporizador() {

            clearTimeout(temporizador);

            temporizador = setTimeout(function () {
                window.location.href = "index.php?sesion=expirada";
            }, SEGUNDOS_INACTIVIDAD * 1000);

        }

        reiniciarTemporizador();

        window.addEventListener("load", function () {

            if (window.jQuery) {

                jQuery(document).ajaxComplete(reiniciarTemporizador);

                // Si el token ya venció, cualquier Ajax recibe 401.
                jQuery(document).ajaxError(function (evento, xhr) {

                    if (xhr.status === 401) {
                        window.location.href = "index.php?sesion=expirada";
                    }

                });

            }

        });

    })();

</script>
