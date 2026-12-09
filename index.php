<?php

/*
 * ==========================================================
 * LANDING PAGE PÚBLICA - WELLMEADOWS HOSPITAL
 * ==========================================================
 * Página de bienvenida en la raíz del proyecto.
 * No depende de la base de datos: siempre carga, aunque
 * el backend falle. El botón "Ingresar a la app" lleva al
 * login (frontend/index.php vía la URL limpia /login).
 *
 * Rutas relativas a la raíz, así funciona igual en:
 *   local   -> http://localhost/ProyectoFinal/
 *   hosting -> https://wellmeadows.atwebpages.com/
 */

header("X-Frame-Options: DENY");

$urlLogin    = "login";
$urlRegistro = "registro";
$anio        = date("Y");

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Wellmeadows Hospital: gestión de médicos, pacientes y citas en un solo lugar.">
    <meta name="theme-color" content="#0b1f1b">

    <title>Wellmeadows Hospital | Cuidado que se siente</title>

    <link rel="icon" type="image/png" href="frontend/assets/img/logo.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="frontend/assets/landing.css">

</head>


<body class="lp">

    <!-- Fondo vivo: auroras, rejilla y grano -->
    <div class="lp-fondo" aria-hidden="true">
        <span class="lp-aurora lp-aurora--1"></span>
        <span class="lp-aurora lp-aurora--2"></span>
        <span class="lp-aurora lp-aurora--3"></span>
        <span class="lp-rejilla"></span>
        <span class="lp-grano"></span>
    </div>

    <div class="lp-cursor" aria-hidden="true"></div>


    <!-- ========================================
         NAVEGACIÓN
    ========================================= -->

    <header class="lp-nav" id="lpNav">

        <a href="#inicio" class="lp-marca">
            <img src="frontend/assets/img/logo.png" alt="" width="38" height="38">
            <span>Wellmeadows<em>Hospital</em></span>
        </a>

        <nav class="lp-nav-enlaces" aria-label="Secciones">
            <a href="#servicios">Servicios</a>
            <a href="#roles">Para quién</a>
            <a href="#seguridad">Seguridad</a>
        </nav>

        <a href="<?php echo $urlLogin; ?>" class="lp-boton lp-boton--mini">
            Ingresar
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>

    </header>


    <main id="inicio">

        <!-- ========================================
             HERO
        ========================================= -->

        <section class="lp-hero">

            <div class="lp-hero-texto">

                <p class="lp-etiqueta revelar">
                    <span class="lp-punto"></span>
                    Sistema hospitalario en línea
                </p>

                <h1 class="lp-titulo revelar">
                    Cuidado que <em>se siente</em>.<br>
                    Gestión que <span class="lp-brillo">fluye</span>.
                </h1>

                <p class="lp-lead revelar">
                    Médicos, pacientes y citas reunidos en una sola experiencia
                    serena, segura y clara. Wellmeadows pone el tiempo de vuelta
                    donde importa: en las personas.
                </p>

                <div class="lp-acciones revelar">

                    <a href="<?php echo $urlLogin; ?>" class="lp-boton lp-boton--principal" id="botonIngresar">
                        <span>Ingresar a la app</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>

                    <a href="<?php echo $urlRegistro; ?>" class="lp-boton lp-boton--fantasma">
                        Soy médico · Crear cuenta
                    </a>

                </div>

                <ul class="lp-sellos revelar">
                    <li>Acceso por roles</li>
                    <li>Sesión con token</li>
                    <li>Pacientes como invitados</li>
                </ul>

            </div>


            <!-- Composición visual -->

            <div class="lp-hero-visual revelar" aria-hidden="true">

                <div class="lp-orbita lp-orbita--1"></div>
                <div class="lp-orbita lp-orbita--2"></div>

                <div class="lp-emblema">
                    <span class="lp-emblema-halo"></span>
                    <img src="frontend/assets/img/logo.png" alt="">
                </div>

                <div class="lp-tarjeta lp-tarjeta--pulso" data-inclinar>
                    <div class="lp-tarjeta-cab">
                        <span class="lp-icono">♥</span>
                        <div>
                            <strong>Pulso del día</strong>
                            <small>Agenda en tiempo real</small>
                        </div>
                    </div>
                    <svg class="lp-ecg" viewBox="0 0 300 70" preserveAspectRatio="none">
                        <path d="M0 40 H70 L82 40 L92 14 L104 62 L116 26 L124 40 H180 L190 40 L198 22 L208 52 L216 40 H300"/>
                    </svg>
                </div>

                <div class="lp-tarjeta lp-tarjeta--cita" data-inclinar>
                    <span class="lp-chip">Próxima cita</span>
                    <strong>09:30</strong>
                    <small>Consulta general · Dr. asignado</small>
                    <div class="lp-barra"><span></span></div>
                </div>

                <div class="lp-tarjeta lp-tarjeta--rol" data-inclinar>
                    <span class="lp-avatar">A</span>
                    <span class="lp-avatar">M</span>
                    <span class="lp-avatar">P</span>
                    <small>Administrador, médicos y pacientes</small>
                </div>

            </div>

            <a href="#servicios" class="lp-bajar" aria-label="Ver más">
                <span></span>
            </a>

        </section>


        <!-- ========================================
             CINTA
        ========================================= -->

        <div class="lp-cinta" aria-hidden="true">
            <div class="lp-cinta-pista">
                <span>Médicos</span><i>✦</i><span>Pacientes</span><i>✦</i><span>Citas</span><i>✦</i>
                <span>Expedientes claros</span><i>✦</i><span>Agenda sin choques</span><i>✦</i><span>Acceso seguro</span><i>✦</i>
                <span>Médicos</span><i>✦</i><span>Pacientes</span><i>✦</i><span>Citas</span><i>✦</i>
                <span>Expedientes claros</span><i>✦</i><span>Agenda sin choques</span><i>✦</i><span>Acceso seguro</span><i>✦</i>
            </div>
        </div>


        <!-- ========================================
             SERVICIOS
        ========================================= -->

        <section class="lp-seccion" id="servicios">

            <header class="lp-seccion-cab revelar">
                <p class="lp-sobretitulo">Lo esencial, impecable</p>
                <h2>Tres pilares. <em>Una sola armonía.</em></h2>
            </header>

            <div class="lp-rejilla-tarjetas">

                <article class="lp-pilar revelar" data-foco>
                    <div class="lp-pilar-icono">
                        <svg viewBox="0 0 24 24"><path d="M12 3v6M9 6h6"/><circle cx="12" cy="15" r="6"/><path d="M12 13v4M10 15h4"/></svg>
                    </div>
                    <span class="lp-num">01</span>
                    <h3>Médicos</h3>
                    <p>Altas, consultas, cambios y bajas del cuerpo médico, con domicilio,
                       departamento y contacto siempre al día.</p>
                </article>

                <article class="lp-pilar revelar" data-foco>
                    <div class="lp-pilar-icono">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                    </div>
                    <span class="lp-num">02</span>
                    <h3>Pacientes</h3>
                    <p>Cada paciente ligado a su médico de cabecera, con historial de
                       registro, datos personales y estado civil ordenados.</p>
                </article>

                <article class="lp-pilar revelar" data-foco>
                    <div class="lp-pilar-icono">
                        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/><path d="M9 15l2 2 4-4"/></svg>
                    </div>
                    <span class="lp-num">03</span>
                    <h3>Citas</h3>
                    <p>Agenda que nunca se empalma: un médico, una fecha, una hora.
                       El sistema cuida que cada cita tenga su lugar.</p>
                </article>

            </div>

        </section>


        <!-- ========================================
             ROLES
        ========================================= -->

        <section class="lp-seccion lp-seccion--roles" id="roles">

            <header class="lp-seccion-cab revelar">
                <p class="lp-sobretitulo">Para cada persona, su espacio</p>
                <h2>Una puerta, <em>tres caminos.</em></h2>
            </header>

            <div class="lp-roles">

                <article class="lp-rol revelar">
                    <span class="lp-rol-letra">A</span>
                    <h3>Administrador</h3>
                    <p>Visión completa del hospital: gestiona médicos, pacientes y citas
                       desde un panel central.</p>
                </article>

                <article class="lp-rol lp-rol--destacado revelar">
                    <span class="lp-rol-letra">M</span>
                    <h3>Médico</h3>
                    <p>Entra con su ID de médico y consulta a sus pacientes y su agenda.
                       ¿Aún sin cuenta? Regístrese en segundos.</p>
                    <a href="<?php echo $urlRegistro; ?>" class="lp-enlace">Crear cuenta de médico →</a>
                </article>

                <article class="lp-rol revelar">
                    <span class="lp-rol-letra">P</span>
                    <h3>Paciente</h3>
                    <p>Sin contraseñas: entre como invitado desde el login y consulte
                       su cita de forma rápida.</p>
                    <a href="<?php echo $urlLogin; ?>" class="lp-enlace">Entrar como invitado →</a>
                </article>

            </div>

        </section>


        <!-- ========================================
             SEGURIDAD
        ========================================= -->

        <section class="lp-seccion" id="seguridad">

            <div class="lp-seguridad revelar">

                <div class="lp-seguridad-texto">
                    <p class="lp-sobretitulo">Confianza por diseño</p>
                    <h2>Su información, <em>en buenas manos.</em></h2>
                    <p>Cada acceso pasa por verificación, cada sesión está firmada
                       y cada rol ve solo lo que le corresponde.</p>
                </div>

                <ul class="lp-escudos">
                    <li>
                        <strong>Token firmado</strong>
                        <span>Sesiones protegidas con JWT que expiran por inactividad.</span>
                    </li>
                    <li>
                        <strong>Código de verificación</strong>
                        <span>CAPTCHA de un solo uso en cada inicio de sesión.</span>
                    </li>
                    <li>
                        <strong>Permisos por rol</strong>
                        <span>Administrador, médico e invitado con accesos distintos.</span>
                    </li>
                </ul>

            </div>

        </section>


        <!-- ========================================
             LLAMADO FINAL
        ========================================= -->

        <section class="lp-final revelar">

            <div class="lp-final-brillo" aria-hidden="true"></div>

            <h2>Todo listo para <em>empezar.</em></h2>

            <p>Inicie sesión y lleve el hospital con la calma que merece.</p>

            <a href="<?php echo $urlLogin; ?>" class="lp-boton lp-boton--principal lp-boton--grande">
                <span>Ingresar a la app</span>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>

        </section>

    </main>


    <footer class="lp-pie">

        <div class="lp-marca">
            <img src="frontend/assets/img/logo.png" alt="" width="30" height="30">
            <span>Wellmeadows<em>Hospital</em></span>
        </div>

        <p>© <?php echo $anio; ?> Wellmeadows Hospital · Sistema de gestión hospitalaria</p>

        <a href="<?php echo $urlLogin; ?>">Iniciar sesión</a>

    </footer>


    <script>

        /*
         * ==========================================================
         * EFECTOS DE LA LANDING (solo visuales)
         * ==========================================================
         */

        const sinMovimiento = window.matchMedia("(prefers-reduced-motion: reduce)").matches;


        // Aparición suave al hacer scroll
        const revelables = document.querySelectorAll(".revelar");

        if ("IntersectionObserver" in window && !sinMovimiento) {

            const observador = new IntersectionObserver((entradas) => {

                entradas.forEach((entrada) => {

                    if (entrada.isIntersecting) {

                        entrada.target.classList.add("visible");

                        observador.unobserve(entrada.target);

                    }

                });

            }, { threshold: 0.15 });

            revelables.forEach((el, i) => {

                el.style.transitionDelay = (i % 4) * 90 + "ms";

                observador.observe(el);

            });

        } else {

            revelables.forEach((el) => el.classList.add("visible"));

        }


        // Barra de navegación sólida al bajar
        const nav = document.getElementById("lpNav");

        const revisarNav = () => nav.classList.toggle("lp-nav--solida", window.scrollY > 24);

        window.addEventListener("scroll", revisarNav, { passive: true });

        revisarNav();


        // Luz que sigue al cursor + foco en tarjetas + inclinación 3D
        if (!sinMovimiento && window.matchMedia("(pointer: fine)").matches) {

            const cursor = document.querySelector(".lp-cursor");

            window.addEventListener("pointermove", (e) => {

                cursor.style.transform = `translate(${e.clientX}px, ${e.clientY}px)`;

            }, { passive: true });

            document.querySelectorAll("[data-foco]").forEach((tarjeta) => {

                tarjeta.addEventListener("pointermove", (e) => {

                    const r = tarjeta.getBoundingClientRect();

                    tarjeta.style.setProperty("--x", (e.clientX - r.left) + "px");
                    tarjeta.style.setProperty("--y", (e.clientY - r.top) + "px");

                });

            });

            const visual = document.querySelector(".lp-hero-visual");

            visual.addEventListener("pointermove", (e) => {

                const r = visual.getBoundingClientRect();
                const dx = (e.clientX - r.left) / r.width - 0.5;
                const dy = (e.clientY - r.top) / r.height - 0.5;

                visual.style.setProperty("--rx", (dy * -10) + "deg");
                visual.style.setProperty("--ry", (dx * 12) + "deg");

            });

            visual.addEventListener("pointerleave", () => {

                visual.style.setProperty("--rx", "0deg");
                visual.style.setProperty("--ry", "0deg");

            });

        } else {

            document.querySelector(".lp-cursor").remove();

        }

    </script>

</body>

</html>
