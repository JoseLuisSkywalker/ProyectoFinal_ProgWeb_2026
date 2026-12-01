<?php
session_start();

require_once __DIR__ . "/../backend/controllers/MedicoController.php";


/*
 * ==========================================================
 * PROCESAR REGISTRO DE MEDICO
 * ==========================================================
 */

$resultadoRegistro = null;

$valoresFormulario = $_POST;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $datosMedico = [

        "nombre" => $_POST["nombre"] ?? "",

        "primerApellido" => $_POST["primer_apellido"] ?? "",

        "segundoApellido" => $_POST["segundo_apellido"] ?? "",

        "numeroDepartamento" => $_POST["numero_departamento"] ?? "",

        "ciudad" => $_POST["ciudad"] ?? "",

        "calle" => $_POST["calle"] ?? "",

        "numeroDomicilio" => $_POST["numero_domicilio"] ?? "",

        "telefono" => $_POST["telefono"] ?? ""

    ];

    $controlador = new MedicoController();

    $resultadoRegistro = $controlador->registrarMedico($datosMedico);

    /*

     * ------------------------------------------------------

     * REGISTRO EXITOSO: GUARDAR MENSAJE Y REDIRIGIR

     * ------------------------------------------------------

     */

    if ($resultadoRegistro["exito"] === true) {

        $_SESSION["toast"] = [

            "tipo" => "success",

            "titulo" => "¡Médico registrado!",

            "mensaje" => $resultadoRegistro["mensaje"],

            "idMedico" => $resultadoRegistro["idMedico"]

        ];

        header("Location: vista_medicos.php");

        exit;

    }

}

?>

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


                    <?php if ($resultadoRegistro !== null): ?>

                        <?php if ($resultadoRegistro["exito"] === true): ?>

                            <div class="alert alert-success alert-dismissible fade show" role="alert">

                                <strong>¡Registro exitoso!</strong>

                                <?php echo htmlspecialchars($resultadoRegistro["mensaje"]); ?>

                                <br>

                                Número de médico registrado:

                                <strong>
                                    <?php echo htmlspecialchars((string) $resultadoRegistro["idMedico"]); ?>
                                </strong>

                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                            </div>

                        <?php else: ?>

                            <div class="alert alert-danger alert-dismissible fade show" role="alert">

                                <strong>Error en el registro.</strong>

                                <?php echo htmlspecialchars($resultadoRegistro["mensaje"]); ?>

                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                            </div>

                        
                        <?php endif; ?>

                <?php endif; ?>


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
                                    value="<?php echo htmlspecialchars($valoresFormulario["nombre"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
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
                                    value="<?php echo htmlspecialchars($valoresFormulario["primer_apellido"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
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
                                    value="<?php echo htmlspecialchars($valoresFormulario["segundo_apellido"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    required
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

        <option value="1" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "1") ? "selected" : ""; ?>>
            Departamento 1
        </option>

        <option value="2" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "2") ? "selected" : ""; ?>>
            Departamento 2
        </option>

        <option value="3" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "3") ? "selected" : ""; ?>>
            Departamento 3
        </option>

        <option value="4" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "4") ? "selected" : ""; ?>>
            Departamento 4
        </option>

        <option value="5" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "5") ? "selected" : ""; ?>>
            Departamento 5
        </option>

        <option value="6" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "6") ? "selected" : ""; ?>>
            Departamento 6
        </option>
        
                <option value="7" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "7") ? "selected" : ""; ?>>
            Departamento 7
        </option>

        <option value="8" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "8") ? "selected" : ""; ?>>
            Departamento 8
        </option>

        <option value="9" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "9") ? "selected" : ""; ?>>
            Departamento 9
        </option>

        <option value="10" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "10") ? "selected" : ""; ?>>
            Departamento 10
        </option>

        <option value="11" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "11") ? "selected" : ""; ?>>
            Departamento 11
        </option>

        <option value="12" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "12") ? "selected" : ""; ?>>
            Departamento 12
        </option>

        <option value="13" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "13") ? "selected" : ""; ?>>
            Departamento 13
        </option>

        <option value="14" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "14") ? "selected" : ""; ?>>
            Departamento 14
        </option>

        <option value="15" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "15") ? "selected" : ""; ?>>
            Departamento 15
        </option>
        
        <option value="16" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "16") ? "selected" : ""; ?>>
            Departamento 16
        </option>

        <option value="17" <?php echo (($valoresFormulario["numero_departamento"] ?? "") == "17") ? "selected" : ""; ?>>
            Departamento 17
        </option>

        

        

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
                                    value="<?php echo htmlspecialchars($valoresFormulario["ciudad"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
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
                                    value="<?php echo htmlspecialchars($valoresFormulario["calle"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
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
                                    value="<?php echo htmlspecialchars($valoresFormulario["numero_domicilio"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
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
                                    maxlength="10"
                                    pattern="[0-9]{10}"
                                    title="Ingrese exactamente 10 dígitos"
                                    value="<?php echo htmlspecialchars($valoresFormulario["telefono"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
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