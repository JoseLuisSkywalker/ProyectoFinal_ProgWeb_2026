<?php
/*
 * ==========================================================
 * PROTEGER LA VISTA (SESION + ROL)
 * ==========================================================
 * También inicia la sesión de PHP para los mensajes toast.
 */

require_once __DIR__ . "/../backend/seguridad/Autenticacion.php";

$usuarioActual = Autenticacion::requerirVista(["admin"]);


require_once __DIR__ . "/../backend/controllers/MedicoController.php";


/*
 * ==========================================================
 * CREAR CONTROLADOR
 * ==========================================================
 */

$controlador = new MedicoController();

$resultadoCambio = null;

$errorSistema = null;


/*
 * ==========================================================
 * IDENTIFICAR EL MEDICO A MODIFICAR
 * ==========================================================
 */

$idMedico = $_SERVER["REQUEST_METHOD"] === "POST"
    ? ($_POST["id_medico"] ?? "")
    : ($_GET["id"] ?? "");

try {

    $medico = $controlador->obtenerMedicoPorId($idMedico);

} catch (RuntimeException $error) {

    $medico = null;

    $errorSistema = $error->getMessage();

}


/*
 * ==========================================================
 * PROCESAR MODIFICACION DE MEDICO
 * ==========================================================
 */

if ($medico !== null && $_SERVER["REQUEST_METHOD"] === "POST") {

    $datosMedico = [

        "nombre" => $_POST["nombre"] ?? "",

        "primerApellido" => $_POST["primer_apellido"] ?? "",

        "segundoApellido" => $_POST["segundo_apellido"] ?? "",

        "numeroDepartamento" => $_POST["numero_departamento"] ?? "",

        "ciudad" => $_POST["ciudad"] ?? "",

        "calle" => $_POST["calle"] ?? "",

        "numeroDomicilio" => $_POST["numero_domicilio"] ?? "",

        "telefono" => $_POST["telefono"] ?? "",

        // Versión que tenía el registro al abrir el formulario
        "version" => $_POST["version"] ?? ""

    ];

    $resultadoCambio = $controlador->actualizarMedico($medico["idMedico"], $datosMedico);


    /*
     * ------------------------------------------------------
     * CAMBIO EXITOSO: GUARDAR MENSAJE Y REDIRIGIR
     * ------------------------------------------------------
     */

    if ($resultadoCambio["exito"] === true) {

        $_SESSION["toast"] = [

            "tipo" => "modificado",

            "titulo" => "¡Médico modificado!",

            "mensaje" => $resultadoCambio["mensaje"],

            "etiqueta" => "Número de médico modificado:",

            "idMedico" => $resultadoCambio["idMedico"]

        ];

        header("Location: " . Rutas::url("medicos"));

        exit;

    }

    /*
     * ------------------------------------------------------
     * CONFLICTO (RACE CONDITION): OTRO USUARIO GUARDO PRIMERO
     * ------------------------------------------------------
     * Se vuelven a leer los datos actuales de la BD para que
     * el usuario los vea antes de guardar otra vez.
     */

    if (!empty($resultadoCambio["conflicto"])) {

        try {

            $medico = $controlador->obtenerMedicoPorId($medico["idMedico"]);

        } catch (RuntimeException $error) {

            $medico = null;

            $errorSistema = $error->getMessage();

        }

    }

}


/*
 * ==========================================================
 * VALORES DEL FORMULARIO
 * ==========================================================
 */

$valoresFormulario = [];

if ($medico !== null) {

    $valoresFormulario = ($resultadoCambio !== null && empty($resultadoCambio["conflicto"])) ? array_map(function ($valor) { return is_scalar($valor) ? (string) $valor : ""; }, $_POST) : [

        "nombre" => $medico["nombre"],

        "primer_apellido" => $medico["primerApellido"],

        "segundo_apellido" => $medico["segundoApellido"],

        "numero_departamento" => $medico["numeroDepartamento"],

        "ciudad" => $medico["ciudad"],

        "calle" => $medico["calle"],

        "numero_domicilio" => $medico["numeroDomicilio"],

        "telefono" => $medico["telefono"]

    ];

}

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

    <link rel="stylesheet" href="assets/estilos.css">

    <title>Modificación de Médicos</title>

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

                    <p>Modificación de datos del personal médico</p>

                </div>


                <!-- USUARIO ACTUAL -->

                <?php include 'includes/usuario_actual.php'; ?>


            </header>



            <!-- ========================================
                 FORMULARIO DE ALTA DE MÉDICOS
            ========================================= -->

            <section class="contenido-vista">


                <!-- ENCABEZADO DEL FORMULARIO -->

                <div class="encabezado-modulo">

                    <div>

                        <h2>Modificar médico</h2>

                        <p>Actualice los campos necesarios y guarde los cambios del médico.</p>

                    </div>

                </div>



                <!-- ========================================
                     PANEL DEL FORMULARIO
                ========================================= -->

                <div class="panel-formulario">


                    <?php if ($errorSistema !== null): ?>

                        <!-- ERROR DEL SISTEMA (POR EJEMPLO SIN CONEXION) -->

                        <div class="alert alert-danger" role="alert">

                            <strong>No se pudo cargar la información.</strong>

                            <?php echo htmlspecialchars($errorSistema, ENT_QUOTES, "UTF-8"); ?>

                        </div>

                        <div class="acciones-formulario">

                            <a href="<?php echo Rutas::url("medicos"); ?>" class="boton-cancelar">

                                Regresar a médicos

                            </a>

                        </div>

                    <?php elseif ($medico === null): ?>

                        <!-- MEDICO NO ENCONTRADO -->

                        <div class="alert alert-danger" role="alert">

                            <strong>Médico no encontrado.</strong>

                            No existe un médico con el identificador indicado.

                        </div>

                        <div class="acciones-formulario">

                            <a href="<?php echo Rutas::url("medicos"); ?>" class="boton-cancelar">

                                Regresar a médicos

                            </a>

                        </div>

                    <?php else: ?>


                    <?php if ($resultadoCambio !== null && $resultadoCambio["exito"] === false): ?>

                        <div class="alert alert-danger alert-dismissible fade show" role="alert">

                            <strong>Error en la modificación.</strong>

                            <?php echo htmlspecialchars($resultadoCambio["mensaje"]); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                        </div>

                    <?php endif; ?>


                    <form action="<?php echo Rutas::url("medicos/editar"); ?>" method="POST" data-validar novalidate>


                        <!-- ID DEL MEDICO (NO SE PUEDE MODIFICAR) -->

                        <input
                            type="hidden"
                            name="id_medico"
                            value="<?php echo htmlspecialchars((string) $medico["idMedico"], ENT_QUOTES, "UTF-8"); ?>"
                        >


                        <!-- VERSION DEL REGISTRO (BLOQUEO OPTIMISTA CONTRA RACE CONDITION) -->

                        <input
                            type="hidden"
                            name="version"
                            value="<?php echo (int) (($resultadoCambio !== null && empty($resultadoCambio["conflicto"])) ? ($_POST["version"] ?? 0) : ($medico["version"] ?? 0)); ?>"
                        >


                        <!-- DATOS PERSONALES -->

                        <div class="seccion-formulario">

                            <h3>Información personal</h3>

                            <p>Datos de identificación del personal médico.</p>

                        </div>


                        <div class="formulario-grid">


                            <!-- ID MÉDICO (SOLO LECTURA) -->

                            <div class="campo-formulario">

                                <label for="id_medico_vista">ID Médico</label>

                                <input
                                    type="text"
                                    id="id_medico_vista"
                                    value="<?php echo htmlspecialchars((string) $medico["idMedico"], ENT_QUOTES, "UTF-8"); ?>"
                                    readonly
                                    disabled
                                >

                            </div>


                            <!-- NOMBRE -->

                            <div class="campo-formulario">

                                <label for="nombre">Nombre</label>

                                <input
                                    type="text"
                                    id="nombre"
                                    name="nombre"
                                    data-regla="nombre"
                                    maxlength="45"
                                    autocomplete="off"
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
                                    data-regla="nombre"
                                    maxlength="45"
                                    autocomplete="off"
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
                                    data-regla="nombre"
                                    maxlength="45"
                                    autocomplete="off"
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

        <option value="" disabled <?php echo ((string) ($valoresFormulario["numero_departamento"] ?? "") === "") ? "selected" : ""; ?>>Seleccione un departamento</option>

        <?php for ($numero = MedicoController::NUMERO_DEPARTAMENTO_MIN; $numero <= MedicoController::NUMERO_DEPARTAMENTO_MAX; $numero++): ?>

            <option value="<?php echo $numero; ?>" <?php echo ((string) ($valoresFormulario["numero_departamento"] ?? "") === (string) $numero) ? "selected" : ""; ?>>
                Departamento <?php echo $numero; ?>
            </option>

        <?php endfor; ?>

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
                                    data-regla="ciudad"
                                    maxlength="45"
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
                                    data-regla="calle"
                                    maxlength="45"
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
                                    data-regla="entero"
                                    data-min="1"
                                    data-max="<?php echo MedicoController::NUMERO_DOMICILIO_MAX; ?>"
                                    inputmode="numeric"
                                    maxlength="<?php echo strlen((string) MedicoController::NUMERO_DOMICILIO_MAX); ?>"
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
                                    data-regla="telefono"
                                    inputmode="numeric"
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


                            <a href="<?php echo Rutas::url("medicos"); ?>" class="boton-cancelar">

                                Cancelar

                            </a>


                            <button type="reset" class="boton-limpiar">

                                Restablecer datos

                            </button>


                            <button type="submit" class="boton-guardar boton-guardar-cambios">

                                Modificar médico

                            </button>


                        </div>


                    </form>

                    <?php endif; ?>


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


<script src="assets/validaciones.js"></script>

</body>

</html>