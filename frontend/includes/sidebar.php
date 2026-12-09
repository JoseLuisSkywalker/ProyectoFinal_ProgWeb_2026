<?php

/*
 * ==========================================================
 * MENU LATERAL SEGUN EL ROL
 * ==========================================================
 * Requiere que la página haya llamado antes a:
 *   $usuarioActual = Autenticacion::requerirVista([...]);
 *
 * Ocultar una opción del menú es solo comodidad visual: la
 * protección real está en requerirVista() / requerirApi().
 */

$paginaActual = basename($_SERVER["PHP_SELF"]);

$esAdmin = isset($usuarioActual) && $usuarioActual["rol"] === "admin";

$esInvitado = !isset($usuarioActual) || $usuarioActual["rol"] === "invitado";

function claseMenu($prefijo, $paginaActual) {

    return strpos($paginaActual, $prefijo) === 0 ? "menu-opcion activo" : "menu-opcion";

}

?>

<!-- ========================================
     MENÚ LATERAL
======================================== -->

<aside class="sidebar" id="sidebar">

    <!-- LOGOTIPO -->

    <div class="logo">

        <div class="logo-imagen">

            <img src="assets/img/logo.png"
                 alt="Logotipo Wellmeadows Hospital">

        </div>

    </div>


    <!-- NAVEGACIÓN -->

    <nav class="menu">

        <p class="menu-titulo">MENÚ PRINCIPAL</p>


        <!-- DASHBOARD (TODOS) -->

        <a href="<?php echo Rutas::url("dashboard"); ?>" class="<?php echo claseMenu("dashboard", $paginaActual); ?>">

            <span class="icono">▦</span>

            Dashboard

        </a>


        <?php if (!$esInvitado): ?>

        <!-- MÉDICOS (ADMIN: ABCC COMPLETO / MEDICO: SOLO CONSULTA) -->

        <a href="<?php echo Rutas::url("medicos"); ?>" class="<?php echo claseMenu("vista_medicos", $paginaActual); ?>">

            <span class="icono">⚕</span>

            Médicos

        </a>


        <!-- PACIENTES -->

        <a href="<?php echo Rutas::url("pacientes"); ?>" class="<?php echo claseMenu("vista_pacientes", $paginaActual); ?>">

            <span class="icono">♙</span>

            Pacientes

        </a>


        <!-- CITAS -->

        <a href="<?php echo Rutas::url("citas"); ?>" class="<?php echo claseMenu("vista_citas", $paginaActual); ?>">

            <span class="icono">▣</span>

            Citas

        </a>

        <?php endif; ?>


        <?php if ($esAdmin): ?>

        <!-- CUENTAS DE MEDICOS (SOLO ADMIN): RESTABLECER CONTRASEÑAS -->

        <p class="menu-titulo">ADMINISTRACIÓN</p>

        <a href="<?php echo Rutas::url("usuarios"); ?>" class="<?php echo claseMenu("vista_usuarios", $paginaActual); ?>">

            <span class="icono">⚿</span>

            Cuentas de médicos

        </a>

        <?php endif; ?>

    </nav>


    <!-- CERRAR SESIÓN -->

    <div class="sidebar-logout">

        <form action="<?php echo Rutas::url("salir"); ?>" method="POST">

            <button type="submit" class="boton-logout">

                <span class="icono">↪</span>

                Cerrar sesión

            </button>

        </form>

    </div>

</aside>
