<?php

/*
 * ==========================================================
 * PROTEGER LA VISTA (SESION + ROL)
 * ==========================================================
 * 
 */

require_once __DIR__ . "/../backend/seguridad/Autenticacion.php";

$usuarioActual = Autenticacion::requerirVista(["admin", "medico", "invitado"]);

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous">
    </script>

    <title>Wellmeadows Hospital | Inicio</title>

    <link rel="stylesheet" href="assets/estilos.css">

    <link rel="stylesheet" href="assets/dashboard.css">

</head>


<body>

    <!-- ========================================
         CONTENEDOR PRINCIPAL
    ========================================= -->

    <div class="contenedor-principal">


        <!-- ========================================
             MENÚ LATERAL
        ========================================= -->
        
        <?php include 'includes/sidebar.php'; ?>


        <!-- ========================================
             FONDO OSCURO DEL SIDEBAR
        ========================================= -->

        <div class="sidebar-overlay" id="sidebarOverlay"></div>



        <!-- ========================================
             CONTENIDO PRINCIPAL
        ========================================= -->

        <main class="contenido">


            <!-- ========================================
                 ENCABEZADO SUPERIOR
            ========================================= -->

            <header class="header">


                <!-- BOTÓN PARA ABRIR SIDEBAR -->

                <button type="button"
                        class="boton-menu"
                        id="botonMenu"
                        aria-label="Abrir menú de navegación"
                        aria-controls="sidebar"
                        aria-expanded="false">

                    ☰

                </button>


                <!-- INFORMACIÓN DEL DASHBOARD -->

                <div>

                    <h1>Dashboard</h1>

                    <p>Panel de administración hospitalaria</p>

                </div>


                <!-- USUARIO ACTUAL -->

                <?php include 'includes/usuario_actual.php'; ?>


            </header>



            <!-- ========================================
                 DASHBOARD
            ========================================= -->

            <section class="contenido-vista">

                <?php if (($_GET["acceso"] ?? "") === "denegado"): ?>

                    <div class="alert alert-warning" role="alert">
                        No tiene permiso para entrar a esa sección.
                    </div>

                <?php endif; ?>



                <!-- BIENVENIDA -->

                <div class="bienvenida">

                    <h2>Bienvenido a Wellmeadows Hospital</h2>

                    <p>

                        Plataforma de gestión hospitalaria diseñada para
                        administrar la información del personal médico,
                        los pacientes y las citas de manera centralizada.
                        Selecciona uno de los módulos para comenzar.

                    </p>

                </div>



                <?php if ($usuarioActual["rol"] !== "invitado"): ?>

                <!-- ========================================
                     RESUMEN DE INFORMACIÓN
                ========================================= -->

                <h3 class="titulo-dashboard">

                    Dashboard de información

                </h3>


                <div class="estadisticas">


                    <!-- MÉDICOS -->

                    <div class="tarjeta">

                        <div class="tarjeta-icono">

                            ⚕

                        </div>

                        <div>

                            <span>Médicos registrados</span>

                            <h2 id="totalMedicos">--</h2>

                        </div>

                    </div>



                    <!-- PACIENTES -->

                    <div class="tarjeta">

                        <div class="tarjeta-icono">

                            ♙

                        </div>

                        <div>

                            <span>Pacientes registrados</span>

                            <h2 id="totalPacientes">--</h2>

                        </div>

                    </div>



                    <!-- CITAS -->

                    <div class="tarjeta">

                        <div class="tarjeta-icono">

                            ▣

                        </div>

                        <div>

                            <span>Citas registradas</span>

                            <h2 id="totalCitas">--</h2>

                        </div>

                    </div>


                    <!-- CITAS PARA HOY -->

                    <div class="tarjeta">

                        <div class="tarjeta-icono">

                            ◷

                        </div>

                        <div>

                            <span>Citas para hoy</span>

                            <h2 id="citasHoy">--</h2>

                        </div>

                    </div>


                    <!-- CITAS PENDIENTES -->

                    <div class="tarjeta">

                        <div class="tarjeta-icono">

                            ⏳

                        </div>

                        <div>

                            <span>Citas pendientes</span>

                            <h2 id="citasPendientes">--</h2>

                        </div>

                    </div>


                    <!-- EDAD PROMEDIO DE PACIENTES -->

                    <div class="tarjeta">

                        <div class="tarjeta-icono">

                            ♥

                        </div>

                        <div>

                            <span>Edad promedio de pacientes</span>

                            <h2 id="edadPromedio">--</h2>

                        </div>

                    </div>


                </div>


                <!-- ========================================
                     ACTIVIDAD DEL HOSPITAL
                     (Los datos los carga y procesa un Web Worker
                     en un hilo separado: assets/dashboard_worker.js)
                ========================================= -->

                <h3 class="titulo-dashboard">

                    Actividad del hospital

                </h3>


                <div class="dashboard-paneles">


                    <!-- MEDICOS CON MAS CITAS (VISTA vw_medicos_mas_citas) -->

                    <div class="panel-dashboard">

                        <h4>Médicos con más citas</h4>

                        <p class="panel-subtitulo">Top 5 por número total de citas</p>

                        <div id="panelRanking">

                            <p class="panel-vacio">Cargando...</p>

                        </div>

                    </div>


                    <!-- PROXIMAS CITAS (VISTA vw_proximas_citas) -->

                    <div class="panel-dashboard">

                        <h4>Próximas citas</h4>

                        <p class="panel-subtitulo">Las siguientes citas programadas</p>

                        <div id="panelProximas">

                            <p class="panel-vacio">Cargando...</p>

                        </div>

                    </div>

                </div>


                <!-- ACTIVIDAD RECIENTE (BITACORA LLENADA POR TRIGGERS) -->

                <div class="panel-dashboard mb-4">

                    <div class="panel-encabezado">

                        <div>

                            <h4>Actividad reciente</h4>

                            <p class="panel-subtitulo">

                                Altas y bajas de citas registradas automáticamente ·
                                <span id="movimientosHoy">--</span> movimientos hoy

                            </p>

                        </div>

                        <?php if ($usuarioActual["rol"] === "admin"): ?>

                            <button type="button" class="btn btn-outline-secondary btn-sm" id="botonDepurar">

                                Depurar bitácora (más de 30 días)

                            </button>

                        <?php endif; ?>

                    </div>

                    <div id="mensajeDepurar"></div>

                    <div id="panelActividad">

                        <p class="panel-vacio">Cargando...</p>

                    </div>

                </div>


                <div class="dashboard-pie">

                    <span id="estadoDashboard">Cargando información...</span>

                    <button type="button" class="btn btn-sm btn-outline-secondary" id="botonActualizar">

                        Actualizar

                    </button>

                </div>





                <?php else: ?>

                    <!-- ========================================
                         PANEL PARA INVITADOS (PACIENTES)
                    ========================================= -->

                    <div class="consulta-cita">

                        <h3 class="titulo-dashboard">Consultar mi cita</h3>

                        <p class="consulta-cita-ayuda">
                            Escriba su número de cita y sus datos tal como los registró en el hospital.
                            Por su privacidad, solo se muestra la cita si <strong>todos</strong> los datos coinciden.
                        </p>

                        <form id="formularioCita" novalidate autocomplete="off">

                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label for="numCita" class="form-label">Número de cita</label>
                                    <input type="text" inputmode="numeric" class="form-control" id="numCita" name="numCita" maxlength="10" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="fechaNacimiento" class="form-label">Fecha de nacimiento</label>
                                    <input type="date" class="form-control" id="fechaNacimiento" name="fechaNacimiento" required>
                                </div>

                                <div class="col-md-4"></div>

                                <div class="col-md-4">
                                    <label for="nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" maxlength="45" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="primerApellido" class="form-label">Primer apellido</label>
                                    <input type="text" class="form-control" id="primerApellido" name="primerApellido" maxlength="45" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="segundoApellido" class="form-label">Segundo apellido</label>
                                    <input type="text" class="form-control" id="segundoApellido" name="segundoApellido" maxlength="45" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="captchaCita" class="form-label">Código de verificación</label>
                                    <div class="captcha-contenedor">
                                        <img src="../backend/scripts/CaptchaImagen.php"
                                             alt="Código de verificación"
                                             class="captcha-imagen"
                                             id="captchaImagenCita"
                                             width="170"
                                             height="56">
                                        <button type="button" class="btn btn-outline-secondary" id="botonNuevoCaptchaCita" aria-label="Cambiar código">↻</button>
                                    </div>
                                    <input type="text" class="form-control mt-2 captcha-campo" id="captchaCita" name="captcha" maxlength="5" placeholder="Escriba los 5 caracteres" required>
                                </div>

                            </div>

                            <button type="submit" class="btn btn-primary mt-3" id="botonConsultarCita">Consultar</button>

                        </form>

                        <div id="resultadoCita" class="mt-3" aria-live="polite"></div>

                    </div>

                <?php endif; ?>


            </section>


        </main>


    </div>



    <!-- ========================================
         JAVASCRIPT
         CONTROL DEL SIDEBAR RESPONSIVE
    ========================================= -->

    <script>

        // ELEMENTOS DEL SIDEBAR

        const sidebar = document.getElementById("sidebar");

        const botonMenu = document.getElementById("botonMenu");

        const sidebarOverlay = document.getElementById("sidebarOverlay");


        // ABRIR SIDEBAR

        botonMenu.addEventListener("click", function() {

            sidebar.classList.add("abierto");

            sidebarOverlay.classList.add("activo");

            botonMenu.setAttribute("aria-expanded", "true");

        });


        // CERRAR SIDEBAR

        function cerrarSidebar() {

            sidebar.classList.remove("abierto");

            sidebarOverlay.classList.remove("activo");

            botonMenu.setAttribute("aria-expanded", "false");

        }


        // CERRAR AL PRESIONAR EL FONDO OSCURO

        sidebarOverlay.addEventListener("click", function() {

            cerrarSidebar();

        });


        // CERRAR AL SELECCIONAR UNA OPCIÓN

        const opcionesMenu = sidebar.querySelectorAll(".menu-opcion");

        opcionesMenu.forEach(function(opcion) {

            opcion.addEventListener("click", function() {

                cerrarSidebar();

            });

        });


        // CERRAR AL REGRESAR A ESCRITORIO

        window.addEventListener("resize", function() {

            if (window.innerWidth > 768) {

                cerrarSidebar();

            }

        });


        // CERRAR AL PRESIONAR ESCAPE

        document.addEventListener("keydown", function(event) {

            if (event.key === "Escape") {

                cerrarSidebar();

            }

        });

    </script>


    <?php if ($usuarioActual["rol"] !== "invitado"): ?>

    <!-- ========================================
         JAVASCRIPT
         DASHBOARD CON WEB WORKER (THREAD)
    ========================================= -->

    <script>

        (function () {

            const URL_API = <?php echo json_encode(Rutas::url("backend/scripts/DashboardAjax.php")); ?>;

            const URL_LOGIN = <?php echo json_encode(Rutas::url("login")); ?>;

            const estado = document.getElementById("estadoDashboard");

            const botonActualizar = document.getElementById("botonActualizar");

            let worker = null;


            // CREAR UN ELEMENTO CON TEXTO SEGURO (SIN innerHTML)

            function crear(etiqueta, clase, texto) {

                const elemento = document.createElement(etiqueta);

                if (clase) elemento.className = clase;

                if (texto !== undefined && texto !== null) elemento.textContent = texto;

                return elemento;

            }

            function vaciar(contenedor, mensajeVacio) {

                contenedor.replaceChildren();

                if (mensajeVacio) contenedor.appendChild(crear("p", "panel-vacio", mensajeVacio));

            }


            // DIBUJAR LO QUE MANDA EL WORKER

            function dibujar(datos) {

                Object.keys(datos.tarjetas).forEach(function (clave) {

                    const elemento = document.getElementById(clave);

                    if (elemento) elemento.textContent = datos.tarjetas[clave];

                });


                const ranking = document.getElementById("panelRanking");

                vaciar(ranking, datos.ranking.length ? null : "No hay médicos registrados.");

                datos.ranking.forEach(function (m) {

                    const fila = crear("div", "barra-fila");

                    const etiqueta = crear("div", "barra-etiqueta");

                    etiqueta.appendChild(crear("span", null, m.nombre));

                    function plural(n, uno, varios) { return n + " " + (n === 1 ? uno : varios); }

                    etiqueta.appendChild(crear("small", null, plural(m.totalCitas, "cita", "citas") + " · " + plural(m.pendientes, "pendiente", "pendientes") + " · " + plural(m.pacientes, "paciente", "pacientes")));

                    const fondo = crear("div", "barra-fondo");

                    const relleno = crear("div", "barra-relleno");

                    fondo.appendChild(relleno);

                    fila.appendChild(etiqueta);

                    fila.appendChild(fondo);

                    ranking.appendChild(fila);

                    requestAnimationFrame(function () { relleno.style.width = m.porcentaje + "%"; });

                });


                const proximas = document.getElementById("panelProximas");

                vaciar(proximas, datos.proximas.length ? null : "No hay citas próximas.");

                datos.proximas.forEach(function (grupo) {

                    proximas.appendChild(crear("div", "dia-titulo", grupo.titulo));

                    grupo.citas.forEach(function (c) {

                        const fila = crear("div", "cita-fila");

                        fila.appendChild(crear("div", "cita-hora", c.hora));

                        const detalle = crear("div", "cita-detalle");

                        detalle.appendChild(crear("strong", null, c.paciente + " (" + c.edad + " años)"));

                        detalle.appendChild(crear("span", null, "Cita #" + c.numCita + " · " + c.medico + " · Depto. " + c.departamento));

                        fila.appendChild(detalle);

                        proximas.appendChild(fila);

                    });

                });


                const actividad = document.getElementById("panelActividad");

                vaciar(actividad, datos.actividad.length ? null : "Todavía no hay movimientos registrados.");

                datos.actividad.forEach(function (a) {

                    const fila = crear("div", "actividad-fila");

                    fila.appendChild(crear("div", "actividad-punto" + (a.accion === "baja" ? " baja" : "")));

                    const texto = crear("div");

                    texto.appendChild(crear("strong", null, a.texto));

                    texto.appendChild(crear("span", null, a.detalle + " · " + a.hace));

                    fila.appendChild(texto);

                    actividad.appendChild(fila);

                });


                estado.textContent = "Actualizado a las " +
                    new Date().toLocaleTimeString("es-MX", { hour: "2-digit", minute: "2-digit" }) +
                    " · datos procesados en segundo plano en " + datos.milisegundos + " ms";

            }


            // PEDIR DATOS AL WORKER

            function cargar() {

                if (!worker) return;

                estado.textContent = "Cargando información...";

                botonActualizar.disabled = true;

                worker.postMessage({ urlApi: URL_API });

            }


            if (!window.Worker) {

                estado.textContent = "Su navegador no permite cargar el dashboard (Web Workers no disponibles).";

                return;

            }

            worker = new Worker("assets/dashboard_worker.js");

            worker.onmessage = function (evento) {

                botonActualizar.disabled = false;

                const datos = evento.data;

                if (datos.tipo === "sesion") {

                    window.location.href = URL_LOGIN;

                    return;

                }

                if (datos.tipo === "error") {

                    estado.textContent = datos.mensaje;

                    return;

                }

                dibujar(datos);

            };

            worker.onerror = function () {

                botonActualizar.disabled = false;

                estado.textContent = "No se pudo cargar el dashboard.";

            };

            botonActualizar.addEventListener("click", cargar);

            cargar();


            // DEPURAR BITACORA (SOLO ADMIN)

            const botonDepurar = document.getElementById("botonDepurar");

            if (botonDepurar) {

                botonDepurar.addEventListener("click", async function () {

                    const mensaje = document.getElementById("mensajeDepurar");

                    botonDepurar.disabled = true;

                    try {

                        const datos = new FormData();

                        datos.append("accion", "depurar");

                        datos.append("dias", "30");

                        const respuesta = await fetch(URL_API, { method: "POST", body: datos, credentials: "same-origin" });

                        if (respuesta.status === 401) {

                            window.location.href = URL_LOGIN;

                            return;

                        }

                        const resultado = await respuesta.json();

                        vaciar(mensaje);

                        mensaje.appendChild(crear("div", "alert " + (resultado.exito ? "alert-success" : "alert-danger") + " py-2", resultado.mensaje));

                        cargar();

                    } catch (error) {

                        vaciar(mensaje);

                        mensaje.appendChild(crear("div", "alert alert-danger py-2", "No se pudo depurar la bitácora."));

                    } finally {

                        botonDepurar.disabled = false;

                    }

                });

            }

        })();

    </script>

    <?php endif; ?>


    <?php if ($usuarioActual["rol"] === "invitado"): ?>

    <!-- ========================================
         JAVASCRIPT
         CONSULTA DE CITA (PACIENTES)
    ========================================= -->

    <script>

        (function () {

            const URL_API_CITA = <?php echo json_encode(Rutas::url("backend/scripts/DashboardAjax.php")); ?>;

            const formulario = document.getElementById("formularioCita");

            const resultado = document.getElementById("resultadoCita");

            const boton = document.getElementById("botonConsultarCita");

            const captchaImagen = document.getElementById("captchaImagenCita");


            function nuevoCaptcha() {

                captchaImagen.src = "../backend/scripts/CaptchaImagen.php?t=" + Date.now();

                formulario.captcha.value = "";

            }

            document.getElementById("botonNuevoCaptchaCita").addEventListener("click", nuevoCaptcha);


            // textContent: nunca se inserta HTML que venga del servidor
            function mostrar(clase, lineas) {

                resultado.replaceChildren();

                const caja = document.createElement("div");

                caja.className = "alert " + clase;

                lineas.forEach(function (linea, i) {

                    const p = document.createElement(i === 0 ? "strong" : "div");

                    p.textContent = linea;

                    caja.appendChild(p);

                });

                resultado.appendChild(caja);

            }

            function formatearFecha(textoFecha) {

                const partes = textoFecha.split("-").map(Number);

                const fecha = new Date(partes[0], partes[1] - 1, partes[2]);

                return fecha.toLocaleDateString("es-MX", {
                    weekday: "long", day: "numeric", month: "long", year: "numeric"
                });

            }


            formulario.addEventListener("submit", async function (evento) {

                evento.preventDefault();

                const campos = ["numCita", "fechaNacimiento", "nombre", "primerApellido", "segundoApellido", "captcha"];

                if (campos.some(function (c) { return formulario[c].value.trim() === ""; })) {

                    mostrar("alert-warning", ["Todos los campos son obligatorios."]);

                    return;

                }

                if (!/^[1-9][0-9]{0,9}$/.test(formulario.numCita.value.trim())) {

                    mostrar("alert-warning", ["El número de cita debe ser un número entero positivo."]);

                    return;

                }

                const datos = new FormData(formulario);

                datos.append("accion", "consultarCita");

                boton.disabled = true;

                try {

                    const respuesta = await fetch(URL_API_CITA, {
                        method: "POST",
                        body: datos,
                        credentials: "same-origin"
                    });

                    if (respuesta.status === 401) {

                        window.location.href = "index.php";

                        return;

                    }

                    const json = await respuesta.json();

                    if (!json.exito) {

                        mostrar("alert-danger", [json.mensaje || "No se pudo consultar la cita."]);

                        return;

                    }

                    const cita = json.cita;

                    mostrar(cita.pendiente ? "alert-success" : "alert-secondary", [
                        cita.pendiente ? "Su cita es a las " + cita.horaCita + " hrs" : "Esta cita ya pasó",
                        "Fecha: " + formatearFecha(cita.fechaCita) + ", " + cita.horaCita + " hrs",
                        "Médico: " + cita.nombreMedico,
                        "Departamento: " + cita.numeroDepartamento
                    ]);

                    // Se borran los datos personales del formulario
                    formulario.reset();

                } catch (error) {

                    mostrar("alert-danger", ["No se pudo conectar con el servidor."]);

                } finally {

                    boton.disabled = false;

                    nuevoCaptcha();

                }

            });

        })();

    </script>

    <?php endif; ?>


</body>

</html>