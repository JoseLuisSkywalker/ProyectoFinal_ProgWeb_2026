<?php

/*
 * ==========================================================
 * LANDING PAGE / LOGIN
 * ==========================================================
 * Si ya hay un token válido, se envía directo al dashboard.
 */

require_once __DIR__ . "/../backend/seguridad/Autenticacion.php";

try {

    if (Autenticacion::usuarioActual() !== null) {

        header("Location: " . Rutas::url("dashboard"));

        exit;

    }

} catch (Throwable $error) {

    // Falta configurar JWT_SECRETO o falla la BD: se muestra el login
    // y el servidor responderá con el error al intentar entrar.

}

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

    <title>Wellmeadows Hospital | Iniciar sesión</title>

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


        <!-- ========================================
             PANEL DE BIENVENIDA
        ========================================= -->

        <section class="login-presentacion">

            <img src="assets/img/logo.png"
                 alt="Logotipo Wellmeadows Hospital"
                 class="login-logo">

            <h1>Wellmeadows Hospital</h1>

            <p>Sistema de gestión de médicos, pacientes y citas.</p>

            <ul class="login-beneficios">

                <li>Acceso por roles: administrador y médicos</li>

                <li>Sesión protegida con token</li>

            </ul>

        </section>


        <!-- ========================================
             FORMULARIO DE INICIO DE SESION
        ========================================= -->

        <section class="login-panel">

            <h2>Iniciar sesión</h2>

            <p class="login-subtitulo">
                Médicos: su usuario es su <strong>ID de médico</strong>.
            </p>

            <?php if (($_GET["sesion"] ?? "") === "expirada"): ?>

                <div class="alert alert-warning" role="alert">
                    Su sesión se cerró por inactividad. Inicie sesión de nuevo.
                </div>

            <?php endif; ?>

            <?php if (($_GET["registro"] ?? "") === "ok"): ?>

                <div class="alert alert-success" role="alert">
                    Cuenta creada. Ya puede iniciar sesión con su ID de médico.
                </div>

            <?php endif; ?>

            <div class="alert alert-danger d-none" id="loginMensaje" role="alert"></div>

            <form id="formularioLogin" novalidate autocomplete="on">

                <div class="mb-3">

                    <label for="usuario" class="form-label">Usuario</label>

                    <input type="text"
                           class="form-control"
                           id="usuario"
                           name="usuario"
                           maxlength="45"
                           autocomplete="username"
                           placeholder="admin o ID de médico"
                           required>

                </div>

                <div class="mb-3">

                    <label for="password" class="form-label">Contraseña</label>

                    <div class="input-group">

                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               maxlength="72"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="botonVerPassword"
                                aria-label="Mostrar contraseña">

                            👁

                        </button>

                    </div>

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
                           autocomplete="off"
                           placeholder="Escriba los 5 caracteres"
                           required>

                </div>

                <button type="submit" class="login-boton" id="botonEntrar">

                    Entrar

                </button>

            </form>

            <!-- ACCESO PARA PACIENTES -->

            <div class="login-separador"><span>o</span></div>

            <button type="button" class="login-boton-invitado" id="botonInvitado">
                Soy paciente · Entrar como invitado
            </button>

            <p class="login-registro">
                ¿Es médico y aún no tiene cuenta?
                <a href="<?php echo Rutas::url("registro"); ?>">Regístrese aquí</a>
            </p>

        </section>

    </main>


    <script>

        const formulario = document.getElementById("formularioLogin");
        const mensaje = document.getElementById("loginMensaje");
        const botonEntrar = document.getElementById("botonEntrar");
        const campoPassword = document.getElementById("password");


        /*
         * ==========================================================
         * MOSTRAR / OCULTAR CONTRASEÑA
         * ==========================================================
         */

        document.getElementById("botonVerPassword").addEventListener("click", () => {

            campoPassword.type = campoPassword.type === "password" ? "text" : "password";

        });


        // CAPTCHA: pedir una imagen nueva (el código es de un solo uso).
        const captchaImagen = document.getElementById("captchaImagen");

        function nuevoCaptcha() {
            captchaImagen.src = "../backend/scripts/CaptchaImagen.php?t=" + Date.now();
            formulario.captcha.value = "";
        }

        document.getElementById("botonNuevoCaptcha").addEventListener("click", nuevoCaptcha);

        function mostrarError(texto) {

            mensaje.textContent = texto;   // textContent evita inyectar HTML

            mensaje.classList.remove("d-none");

        }


        /*
         * ==========================================================
         * ENTRAR COMO INVITADO (PACIENTES)
         * ==========================================================
         */

        document.getElementById("botonInvitado").addEventListener("click", async () => {

            const datos = new FormData();

            datos.append("accion", "invitado");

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

                mostrarError(resultado.mensaje || "No se pudo entrar como invitado.");

            } catch (error) {

                mostrarError("No se pudo conectar con el servidor.");

            }

        });


        /*
         * ==========================================================
         * ENVIAR LOGIN
         * ==========================================================
         */

        formulario.addEventListener("submit", async (evento) => {

            evento.preventDefault();

            mensaje.classList.add("d-none");

            const usuario = formulario.usuario.value.trim();

            const password = formulario.password.value;

            if (usuario === "" || password === "") {

                mostrarError("Ingrese su usuario y contraseña.");

                return;

            }

            if (formulario.captcha.value.trim().length !== 5) {

                mostrarError("Escriba el código de verificación de 5 caracteres.");

                return;

            }

            if (!/^(admin|[1-9][0-9]{0,9})$/.test(usuario)) {

                mostrarError("El usuario debe ser \"admin\" o su ID de médico (solo números).");

                return;

            }

            const datos = new FormData(formulario);

            datos.append("accion", "login");

            // Evita doble envío (doble clic).
            botonEntrar.disabled = true;

            botonEntrar.textContent = "Verificando...";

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

                mostrarError(resultado.mensaje || "No se pudo iniciar sesión.");

                formulario.password.value = "";

                nuevoCaptcha();

            } catch (error) {

                mostrarError("No se pudo conectar con el servidor.");

                nuevoCaptcha();

            } finally {

                botonEntrar.disabled = false;

                botonEntrar.textContent = "Entrar";

            }

        });

    </script>

</body>

</html>
