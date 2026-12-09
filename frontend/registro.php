<?php

/*
 * ==========================================================
 * REGISTRO DE MEDICOS (SIGN UP)
 * ==========================================================
 * El médico usa su idMedico como usuario y elige su
 * contraseña.
 */

require_once __DIR__ . "/../backend/config/Rutas.php";

header("X-Frame-Options: DENY");

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Base para que CSS, imágenes y Ajax funcionen también con URLs limpias -->
    <base href="<?php echo Rutas::url("frontend/"); ?>">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">

    <link rel="stylesheet" href="assets/login.css?v=<?php echo filemtime(__DIR__ . "/assets/login.css"); ?>">

    <title>Wellmeadows Hospital | Registro de médicos</title>

</head>

<body class="login-body">

    <!-- REGRESAR A LA LANDING PAGE -->

    <a href="<?php echo Rutas::url(""); ?>" class="login-volver" aria-label="Volver a la página de inicio">
        <span class="login-volver-icono" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
        </span>
        <span class="login-volver-texto">Volver al inicio</span>
    </a>


    <main class="login-contenedor">

        <!-- PANEL DE BIENVENIDA -->

        <section class="login-presentacion">

            <img src="assets/img/logo.png"
                 alt="Logotipo Wellmeadows Hospital"
                 class="login-logo">

            <h1>Registro de médicos</h1>

            <p>Cree su cuenta para acceder al sistema.</p>

            <ul class="login-beneficios">
                <li>Su usuario será su ID de médico</li>
                <li>Elija una contraseña segura</li>
            </ul>

        </section>

        <!-- FORMULARIO DE REGISTRO -->

        <section class="login-panel">

            <h2>Crear cuenta</h2>

            <p class="login-subtitulo">
                Si no conoce su ID de médico, solicítelo al administrador.
            </p>

            <div class="alert alert-danger d-none" id="registroMensaje" role="alert"></div>

            <form id="formularioRegistro" novalidate autocomplete="off">

                <div class="mb-3">

                    <label for="idMedico" class="form-label">ID de médico (será su usuario)</label>

                    <input type="text"
                           class="form-control"
                           id="idMedico"
                           name="idMedico"
                           maxlength="10"
                           inputmode="numeric"
                           autocomplete="username"
                           required>

                </div>

                <div class="mb-3">

                    <label for="password" class="form-label">Contraseña</label>

                    <input type="password"
                           class="form-control"
                           id="password"
                           name="password"
                           maxlength="72"
                           autocomplete="new-password"
                           required>

                    <div class="login-ayuda mt-1">
                        Mínimo 8 caracteres, con mayúscula, minúscula y número.
                    </div>

                </div>

                <div class="mb-3">

                    <label for="confirmacion" class="form-label">Confirmar contraseña</label>

                    <input type="password"
                           class="form-control"
                           id="confirmacion"
                           name="confirmacion"
                           maxlength="72"
                           autocomplete="new-password"
                           required>

                </div>

                <!-- CAPTCHA -->

                <div class="mb-3">

                    <label for="captcha" class="form-label">Código de verificación</label>

                    <div class="captcha-contenedor">

                        <img src="../backend/scripts/CaptchaImagen.php"
                             alt="Código de verificación"
                             class="captcha-imagen"
                             id="captchaImagen"
                             width="170"
                             height="56">

                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="botonNuevoCaptcha"
                                aria-label="Cambiar código">↻</button>

                    </div>

                    <input type="text"
                           class="form-control mt-2 captcha-campo"
                           id="captcha"
                           name="captcha"
                           maxlength="5"
                           placeholder="Escriba los 5 caracteres"
                           required>

                </div>

                <button type="submit" class="login-boton" id="botonRegistrar">Crear cuenta</button>

            </form>

            <p class="login-registro">
                ¿Ya tiene cuenta? <a href="<?php echo Rutas::url("login"); ?>">Inicie sesión</a>
            </p>

        </section>

    </main>

    <script>

        const formulario = document.getElementById("formularioRegistro");
        const mensaje = document.getElementById("registroMensaje");
        const botonRegistrar = document.getElementById("botonRegistrar");
        const captchaImagen = document.getElementById("captchaImagen");

        function nuevoCaptcha() {
            captchaImagen.src = "../backend/scripts/CaptchaImagen.php?t=" + Date.now();
            formulario.captcha.value = "";
        }

        document.getElementById("botonNuevoCaptcha").addEventListener("click", nuevoCaptcha);

        function mostrarError(texto) {
            mensaje.textContent = texto;
            mensaje.classList.remove("d-none");
            mensaje.scrollIntoView({ behavior: "smooth", block: "center" });
        }

        // VALIDACIONES EN EL NAVEGADOR (el servidor vuelve a validar todo)
        function validar() {

            const idMedico = formulario.idMedico.value.trim();
            const password = formulario.password.value;
            const confirmacion = formulario.confirmacion.value;

            if (!/^[1-9][0-9]{0,9}$/.test(idMedico)) {
                return "El ID de médico debe contener solo números.";
            }

            if (password.length < 8 || !/[A-Z]/.test(password)
                || !/[a-z]/.test(password) || !/[0-9]/.test(password)) {
                return "La contraseña debe tener mínimo 8 caracteres, con mayúscula, minúscula y número.";
            }

            if (password !== confirmacion) {
                return "Las contraseñas no coinciden.";
            }

            if (formulario.captcha.value.trim().length !== 5) {
                return "Escriba el código de verificación de 5 caracteres.";
            }

            return null;

        }

        // ENVIAR REGISTRO
        formulario.addEventListener("submit", async (evento) => {

            evento.preventDefault();

            mensaje.classList.add("d-none");

            const error = validar();

            if (error !== null) {
                mostrarError(error);
                return;
            }

            const datos = new FormData(formulario);
            datos.append("accion", "registro");

            // Evita doble envío (doble clic).
            botonRegistrar.disabled = true;
            botonRegistrar.textContent = "Registrando...";

            try {

                const respuesta = await fetch("../backend/scripts/AuthAjax.php", {
                    method: "POST",
                    body: datos,
                    credentials: "same-origin"
                });

                const resultado = await respuesta.json();

                if (resultado.exito) {
                    window.location.href = resultado.redireccion;
                    return;
                }

                mostrarError(resultado.mensaje || "No se pudo crear la cuenta.");
                nuevoCaptcha();

            } catch (error) {

                mostrarError("No se pudo conectar con el servidor.");
                nuevoCaptcha();

            } finally {

                botonRegistrar.disabled = false;
                botonRegistrar.textContent = "Crear cuenta";

            }

        });

    </script>

</body>

</html>
