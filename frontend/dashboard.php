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

                            <h2>--</h2>

                        </div>

                    </div>



                    <!-- PACIENTES -->

                    <div class="tarjeta">

                        <div class="tarjeta-icono">

                            ♙

                        </div>

                        <div>

                            <span>Pacientes registrados</span>

                            <h2>--</h2>

                        </div>

                    </div>



                    <!-- CITAS -->

                    <div class="tarjeta">

                        <div class="tarjeta-icono">

                            ▣

                        </div>

                        <div>

                            <span>Citas registradas</span>

                            <h2>--</h2>

                        </div>

                    </div>


                </div>



                <!-- ========================================
                     HERRAMIENTAS ADMINISTRATIVAS
                ========================================= -->

                <h3 class="titulo-dashboard">

                    Herramientas administrativas

                </h3>


                <div class="herramientas-dashboard">


                    <!-- GENERAR GRÁFICA -->

                    <div class="herramienta">

                        <div class="herramienta-icono">

                            📊

                        </div>

                        <div class="herramienta-informacion">

                            <h4>Generar gráfica de médicos</h4>

                            <p>

                                Consultar estadísticas y visualizar información
                                mediante representaciones gráficas de los médicos
                                más cotizados.

                            </p>

                            <button type="button" class="btn btn-primary">

                                Generar gráfica

                            </button>

                        </div>

                    </div>



                    <!-- GENERAR REPORTE PDF -->

                    <div class="herramienta">

                        <div class="herramienta-icono">

                            📄

                        </div>

                        <div class="herramienta-informacion">

                            <h4>Generar reporte PDF de pacientes con su información</h4>

                            <p>

                                Generar documentos PDF con información
                                relevante del sistema hospitalario.

                            </p>

                            <button type="button" class="btn btn-primary">

                                Generar reporte

                            </button>

                        </div>

                    </div>



                    <!-- CALENDARIO DE CITAS -->

                    <div class="herramienta">

                        <div class="herramienta-icono">

                            📅

                        </div>

                        <div class="herramienta-informacion">

                            <h4>Calendario de Citas</h4>

                            <p>

                                Consultar información mediante una vista
                                personalizada de la base de datos para
                                ver disponibilidad de citas y horarios de médicos.

                            </p>

                            <button type="button" class="btn btn-primary">

                                Consultar vista

                            </button>

                        </div>

                    </div>



                    <!-- CONSULTA RÁPIDA -->

                    <div class="herramienta">

                        <div class="herramienta-icono">

                            🕒

                        </div>

                        <div class="herramienta-informacion">

                            <h4>Consulta rápida</h4>

                            <p>

                                Consultar información mediante una vista
                                personalizada de la base de datos.

                            </p>

                            <button type="button" class="btn btn-primary">

                                Consultar vista

                            </button>

                        </div>

                    </div>


                </div>


                <?php else: ?>

                    <!-- ========================================
                         PANEL PARA INVITADOS (PACIENTES)
                    ========================================= -->

                    <div class="alert alert-info" role="alert">
                        Está navegando como <strong>invitado</strong>. Muy pronto podrá
                        consultar aquí sus citas.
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


</body>

</html>