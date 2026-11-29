<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">

    <link rel="stylesheet" href="assets/estilos.css">

    <title>Alta de Médicos</title>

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

        <!-- FONDO OSCURO PARA EL MENÚ LATERAL -->

<div class="sidebar-overlay" id="sidebarOverlay"></div>



        <!-- ========================================
             CONTENIDO PRINCIPAL
        ========================================= -->

        <main class="contenido">


            <!-- ENCABEZADO SUPERIOR -->

            <header class="header">

             <!-- BOTÓN PARA ABRIR EL SIDEBAR -->

    <button

        type="button"

        class="boton-menu"

        id="botonMenu"

        aria-label="Abrir menú lateral"

        aria-expanded="false">

        ☰

    </button>

                <div>

                    <h1>Gestión de Médicos</h1>

                    <p>Registro de nuevo personal médico</p>

                </div>


                <!-- USUARIO ACTUAL -->

                <div class="usuario">

                    <div class="usuario-avatar">

                        A

                    </div>

                    <div>

                        <strong>Administrador</strong>

                        <span>Administrador del sistema</span>

                    </div>

                </div>

            </header>



            <!-- ========================================
                 FORMULARIO DE ALTA DE MÉDICOS
            ========================================= -->

            <section class="contenido-vista">


                <!-- ENCABEZADO DEL FORMULARIO -->

                <div class="encabezado-modulo">

                    <div>

                        <h2>Registrar nuevo médico</h2>

                        <p>Complete los siguientes campos para registrar un médico en el sistema.</p>

                    </div>

                </div>



                <!-- ========================================
                     PANEL DEL FORMULARIO
                ========================================= -->

                <div class="panel-formulario">


                    <form action="#" method="POST">


                        <!-- DATOS PERSONALES -->

                        <div class="seccion-formulario">

                            <h3>Información personal</h3>

                            <p>Datos de identificación del personal médico.</p>

                        </div>


                        <div class="formulario-grid">


                            <!-- NOMBRE -->

                            <div class="campo-formulario">

                                <label for="nombre">Nombre</label>

                                <input
                                    type="text"
                                    id="nombre"
                                    name="nombre"
                                    placeholder="Ingrese el nombre"
                                    required
                                >

                            </div>


                            <!-- PRIMER APELLIDO -->

                            <div class="campo-formulario">

                                <label for="primer_apellido">Primer apellido</label>

                                <input
                                    type="text"
                                    id="primer_apellido"
                                    name="primer_apellido"
                                    placeholder="Ingrese el primer apellido"
                                    required
                                >

                            </div>


                            <!-- SEGUNDO APELLIDO -->

                            <div class="campo-formulario">

                                <label for="segundo_apellido">Segundo apellido</label>

                                <input
                                    type="text"
                                    id="segundo_apellido"
                                    name="segundo_apellido"
                                    placeholder="Ingrese el segundo apellido"
                                >

                            </div>


<!-- DEPARTAMENTO -->

<div class="campo-formulario">

    <label for="numero_departamento">Número de departamento</label>

    <select
        id="numero_departamento"
        name="numero_departamento"
        required
    >

        <option value="" disabled selected>Seleccione un departamento</option>

        <option value="1">Departamento 1</option>
        <option value="2">Departamento 2</option>
        <option value="3">Departamento 3</option>
        <option value="4">Departamento 4</option>
        <option value="5">Departamento 5</option>
        <option value="6">Departamento 6</option>
        <option value="7">Departamento 7</option>
        <option value="8">Departamento 8</option>
        <option value="9">Departamento 9</option>
        <option value="10">Departamento 10</option>
        <option value="11">Departamento 11</option>
        <option value="12">Departamento 12</option>
        <option value="13">Departamento 13</option>
        <option value="14">Departamento 14</option>
        <option value="15">Departamento 15</option>
        <option value="16">Departamento 16</option>
        <option value="17">Departamento 17</option>

    </select>

</div>


                        </div>



                        <!-- ========================================
                             DATOS DEL DOMICILIO
                        ========================================= -->

                        <div class="seccion-formulario">

                            <h3>Información de domicilio</h3>

                            <p>Datos de ubicación y residencia del médico.</p>

                        </div>


                        <div class="formulario-grid">


                            <!-- CIUDAD -->

                            <div class="campo-formulario">

                                <label for="ciudad">Ciudad</label>

                                <input
                                    type="text"
                                    id="ciudad"
                                    name="ciudad"
                                    placeholder="Ingrese la ciudad"
                                    required
                                >

                            </div>


                            <!-- CALLE -->

                            <div class="campo-formulario">

                                <label for="calle">Calle</label>

                                <input
                                    type="text"
                                    id="calle"
                                    name="calle"
                                    placeholder="Ingrese la calle"
                                    required
                                >

                            </div>


                            <!-- NÚMERO DE DOMICILIO -->

                            <div class="campo-formulario">

                                <label for="numero_domicilio">Número de domicilio</label>

                                <input
                                    type="text"
                                    id="numero_domicilio"
                                    name="numero_domicilio"
                                    placeholder="Ingrese el número de domicilio"
                                    required
                                >

                            </div>


                            <!-- TELÉFONO -->

                            <div class="campo-formulario">

                                <label for="telefono">Teléfono</label>

                                <input
                                    type="tel"
                                    id="telefono"
                                    name="telefono"
                                    placeholder="Ingrese el número telefónico"
                                    required
                                >

                            </div>


                        </div>



                        <!-- ========================================
                             BOTONES DEL FORMULARIO
                        ========================================= -->

                        <div class="acciones-formulario">


                            <a href="vista_medicos.php" class="boton-cancelar">

                                Cancelar

                            </a>


                            <button type="reset" class="boton-limpiar">

                                Limpiar campos

                            </button>


                            <button type="submit" class="boton-guardar">

                                Registrar médico

                            </button>


                        </div>


                    </form>


                </div>


            </section>


        </main>


    </div>

<script>

/* ========================================
   FUNCIONALIDAD DEL SIDEBAR
======================================== */

// Obtener elementos HTML

const sidebar = document.querySelector(".sidebar");

const botonMenu = document.getElementById("botonMenu");

const sidebarOverlay = document.getElementById("sidebarOverlay");

const opcionesMenu = document.querySelectorAll(".menu-opcion");


// ========================================
// ABRIR Y CERRAR SIDEBAR
// ========================================

botonMenu.addEventListener("click", function() {

    sidebar.classList.toggle("abierto");

    sidebarOverlay.classList.toggle("activo");

    const menuAbierto = sidebar.classList.contains("abierto");

    botonMenu.setAttribute("aria-expanded", menuAbierto);

});


// ========================================
// CERRAR SIDEBAR AL PRESIONAR EL OVERLAY
// ========================================

sidebarOverlay.addEventListener("click", function() {

    sidebar.classList.remove("abierto");

    sidebarOverlay.classList.remove("activo");

    botonMenu.setAttribute("aria-expanded", "false");

});


// ========================================
// CERRAR SIDEBAR AL SELECCIONAR UNA OPCIÓN
// ========================================

opcionesMenu.forEach(function(opcion) {

    opcion.addEventListener("click", function() {

        sidebar.classList.remove("abierto");

        sidebarOverlay.classList.remove("activo");

        botonMenu.setAttribute("aria-expanded", "false");

    });

});


// ========================================
// CERRAR SIDEBAR CON LA TECLA ESCAPE
// ========================================

document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {

        sidebar.classList.remove("abierto");

        sidebarOverlay.classList.remove("activo");

        botonMenu.setAttribute("aria-expanded", "false");

    }

});


// ========================================
// CERRAR SIDEBAR AL REGRESAR A ESCRITORIO
// ========================================

window.addEventListener("resize", function() {

    if (window.innerWidth > 768) {

        sidebar.classList.remove("abierto");

        sidebarOverlay.classList.remove("activo");

        botonMenu.setAttribute("aria-expanded", "false");

    }

});

</script>


</body>

</html>