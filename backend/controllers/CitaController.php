<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/CitaRepositoryInterface.php";
require_once __DIR__ . "/../interfaces/PacienteRepositoryInterface.php";
require_once __DIR__ . "/../validadores/ValidadorCampos.php";
require_once __DIR__ . "/../validadores/ManejadorErroresBD.php";

class CitaController {

    /*
     * ----------------------------------------------------------
     * EL CONTROLADOR DEPENDE DE LAS INTERFACES, NO DE LAS
     * CLASES CONCRETAS (INVERSION DE DEPENDENCIAS)
     * ----------------------------------------------------------
     */

    private CitaRepositoryInterface $citaRepository;

    private PacienteRepositoryInterface $pacienteRepository;


    /*
     * ----------------------------------------------------------
     * LIMITES
     * ----------------------------------------------------------
     */

    public const ANIOS_MAXIMOS_ADELANTE = 5;

    public const LONGITUD_BUSQUEDA = 100;


    /*
     * ==========================================================
     * CONSTRUCTOR
     * ==========================================================
     */

    public function __construct(
        ?CitaRepositoryInterface $citaRepository = null,
        ?PacienteRepositoryInterface $pacienteRepository = null
    ) {

        $this->citaRepository = $citaRepository
            ?? RepositoryFactory::crearCitaRepository();

        $this->pacienteRepository = $pacienteRepository
            ?? RepositoryFactory::crearPacienteRepository();

    }


    /*
     * ==========================================================
     * REGISTRAR CITA
     * ==========================================================
     */

    public function registrarCita($datos) {

        /*
         * ------------------------------------------------------
         * VALIDAR Y LIMPIAR LOS DATOS DE LA CITA
         * ------------------------------------------------------
         */

        $validacion = $this->validarDatosCita($datos);

        if ($validacion["exito"] === false) {

            return $validacion;

        }

        $datosCita = $validacion["datos"];


        /*
         * ------------------------------------------------------
         * EJECUTAR REGISTRO MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

            if ($this->citaRepository->existeCitaEnHorario(
                $datosCita["fechaCita"],
                $datosCita["horaCita"],
                $datosCita["idMedico"]
            )) {

                return $this->respuestaHorarioOcupado();

            }

            $numCita = $this->citaRepository->registrar($datosCita);

            return [

                "exito" => true,

                "mensaje" => "La cita se registró correctamente.",

                "numCita" => $numCita

            ];

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje(
                    $error,
                    "Ocurrió un error al registrar la cita.",
                    $this->mensajesErrorBD()
                )
            );

        }

    }


    /*
     * ==========================================================
     * CONSULTAR TODAS LAS CITAS
     * ==========================================================
     */

    public function obtenerCitas() {

        try {

            return $this->citaRepository->obtenerTodos();

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar las citas."
            );

        }

    }


    /*
     * ==========================================================
     * BUSCAR CITAS
     * ==========================================================
     */

    public function buscarCitas($termino) {

        $termino = is_scalar($termino) ? trim((string) $termino) : "";

        $termino = mb_substr($termino, 0, self::LONGITUD_BUSQUEDA, "UTF-8");

        if ($termino === "") {

            return $this->obtenerCitas();

        }

        try {

            return $this->citaRepository->buscar($termino);

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al buscar citas."
            );

        }

    }


    /*
     * ==========================================================
     * CONSULTAR UNA CITA POR SU NUMERO
     * ==========================================================
     */

    public function obtenerCitaPorId($id) {

        if (!ValidadorCampos::esId($id)) {

            return null;

        }

        try {

            $cita = $this->citaRepository->obtenerPorId((int) $id);

            return $cita !== false ? $cita : null;

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar la cita."
            );

        }

    }


    /*
     * ==========================================================
     * CONSULTAR PACIENTES PARA EL SELECT DEL FORMULARIO
     * ==========================================================
     * Cada paciente incluye su medico asignado (idMedico y
     * nombreMedico), que se muestra al seleccionarlo.
     */

    public function obtenerPacientesDisponibles() {

        try {

            return $this->pacienteRepository->obtenerTodos();

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar los pacientes disponibles."
            );

        }

    }


    /*
     * ==========================================================
     * ACTUALIZAR CITA
     * ==========================================================
     */

    public function actualizarCita($id, $datos) {

        /*
         * ------------------------------------------------------
         * VALIDAR EL NUMERO DE CITA
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esId($id)) {

            return ValidadorCampos::error("El número de cita no es válido.");

        }

        $id = (int) $id;


        /*
         * ------------------------------------------------------
         * VERSION QUE EL USUARIO TENIA AL ABRIR EL FORMULARIO
         * (BLOQUEO OPTIMISTA CONTRA RACE CONDITION)
         * ------------------------------------------------------
         */

        $version = is_array($datos) ? ($datos["version"] ?? "") : "";

        if (!ValidadorCampos::esId($version)) {

            return ValidadorCampos::error("No se pudo verificar la versión de la cita. Recargue la página e intente de nuevo.");

        }

        $version = (int) $version;


        try {

            /*
             * --------------------------------------------------
             * VERIFICAR QUE LA CITA EXISTA
             * --------------------------------------------------
             */

            $citaActual = $this->citaRepository->obtenerPorId($id);

            if ($citaActual === false) {

                return ValidadorCampos::error(
                    "La cita que intenta modificar ya no existe. Es posible que haya sido eliminada."
                );

            }


            /*
             * --------------------------------------------------
             * VALIDAR Y LIMPIAR LOS DATOS DE LA CITA
             * (MISMAS REGLAS QUE EN EL REGISTRO)
             * --------------------------------------------------
             */

            $validacion = $this->validarDatosCita($datos, $citaActual);

            if ($validacion["exito"] === false) {

                return $validacion;

            }

            $datosCita = $validacion["datos"];


            /*
             * --------------------------------------------------
             * VERIFICAR QUE EL HORARIO ESTE LIBRE
             * (IGNORANDO LA PROPIA CITA)
             * --------------------------------------------------
             */

            if ($this->citaRepository->existeCitaEnHorario(
                $datosCita["fechaCita"],
                $datosCita["horaCita"],
                $datosCita["idMedico"],
                $id
            )) {

                return $this->respuestaHorarioOcupado();

            }

            /*
             * --------------------------------------------------
             * SI NO SE ACTUALIZO NINGUNA FILA, OTRO USUARIO LO
             * MODIFICO (O ELIMINO) MIENTRAS SE EDITABA
             * --------------------------------------------------
             */

            if ($this->citaRepository->actualizar($id, $datosCita, $version) === 0) {

                return [

                    "exito" => false,

                    "conflicto" => true,

                    "mensaje" => "Otro usuario modificó este registro mientras usted lo editaba. Se cargaron los datos más recientes: revíselos y guarde de nuevo."

                ];

            }

            return [

                "exito" => true,

                "mensaje" => "La cita se modificó correctamente.",

                "numCita" => $id

            ];

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje(
                    $error,
                    "Ocurrió un error al modificar la cita.",
                    $this->mensajesErrorBD()
                )
            );

        }

    }


    /*
     * ==========================================================
     * ELIMINAR CITA
     * ==========================================================
     */

    public function eliminarCita($id) {

        /*
         * ------------------------------------------------------
         * VALIDAR EL NUMERO DE CITA
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esId($id)) {

            return ValidadorCampos::error("El número de cita no es válido.");

        }

        $id = (int) $id;


        /*
         * ------------------------------------------------------
         * EJECUTAR ELIMINACION MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

            $filasEliminadas = $this->citaRepository->eliminar($id);

            if ($filasEliminadas === 0) {

                return ValidadorCampos::error(
                    "La cita que intenta eliminar no existe o ya fue eliminada."
                );

            }

            return [

                "exito" => true,

                "mensaje" => "La cita se eliminó correctamente.",

                "numCita" => $id

            ];

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "Ocurrió un error al eliminar la cita.")
            );

        }

    }


    /*
     * ==========================================================
     * RESPUESTA CUANDO EL HORARIO YA ESTA OCUPADO
     * ==========================================================
     */

    private function respuestaHorarioOcupado() {

        return ValidadorCampos::error(
            "El médico ya tiene una cita registrada en esa fecha y hora. Seleccione otro horario."
        );

    }


    /*
     * ==========================================================
     * MENSAJES PARA ERRORES DE MYSQL PROPIOS DE CITAS
     * ==========================================================
     */

    private function mensajesErrorBD() {

        return [

            1062 => $this->respuestaHorarioOcupado()["mensaje"],

            1452 => "El paciente ya no existe o cambió de médico asignado. Actualice la página e intente de nuevo."

        ];

    }


    /*
     * ==========================================================
     * VALIDAR DATOS DE LA CITA
     * ==========================================================
     */

    private function validarDatosCita($datos, $citaActual = null) {

        /*
         * ------------------------------------------------------
         * VERIFICAR QUE LOS DATOS SEAN UN ARREGLO
         * ------------------------------------------------------
         */

        if (!is_array($datos)) {

            return ValidadorCampos::error("Los datos recibidos no son válidos.");

        }


        /*
         * ------------------------------------------------------
         * OBTENER LOS DATOS DE LA CITA
         * ------------------------------------------------------
         */

        $campos = [

            "idPaciente" => "paciente",

            "fechaCita" => "fecha de la cita",

            "horaCita" => "hora de la cita"

        ];

        $valores = [];

        foreach ($campos as $clave => $etiqueta) {

            $valor = ValidadorCampos::texto($datos, $clave);

            if ($valor === null) {

                return ValidadorCampos::error("El campo $etiqueta no es válido.");

            }

            $valores[$clave] = $valor;

        }


        /*
         * ------------------------------------------------------
         * VALIDAR CAMPOS OBLIGATORIOS
         * ------------------------------------------------------
         */

        $faltantes = [];

        foreach ($campos as $clave => $etiqueta) {

            if ($valores[$clave] === "") {

                $faltantes[] = $etiqueta;

            }

        }

        if (count($faltantes) > 0) {

            return ValidadorCampos::error(
                count($faltantes) === count($campos)
                    ? "Todos los campos son obligatorios."
                    : "Faltan campos obligatorios: " . implode(", ", $faltantes) . "."
            );

        }


        /*
         * ------------------------------------------------------
         * VALIDAR FECHA DE LA CITA (AAAA-MM-DD, NO PASADA)
         * ------------------------------------------------------
         */

        $fechaCita = $valores["fechaCita"];

        $fecha = ValidadorCampos::fecha($fechaCita);

        if ($fecha === null) {

            return ValidadorCampos::error(
                "La fecha de la cita no es válida. Use una fecha existente con formato AAAA-MM-DD."
            );

        }

        $conservaFechaActual = $citaActual !== null
            && $citaActual["fechaCita"] === $fechaCita;

        $hoy = new DateTime("today");

        if ($fecha < $hoy && !$conservaFechaActual) {

            return ValidadorCampos::error("La fecha de la cita no puede ser anterior a hoy.");

        }

        $fechaLimite = (clone $hoy)->modify("+" . self::ANIOS_MAXIMOS_ADELANTE . " years");

        if ($fecha > $fechaLimite) {

            return ValidadorCampos::error(
                "La fecha de la cita no puede ser posterior a " . $fechaLimite->format("d/m/Y")
                . " (máximo " . self::ANIOS_MAXIMOS_ADELANTE . " años)."
            );

        }


        /*
         * ------------------------------------------------------
         * VALIDAR HORA DE LA CITA (HH:MM, 24 HORAS)
         * ------------------------------------------------------
         */

        $horaCita = ValidadorCampos::hora($valores["horaCita"]);

        if ($horaCita === null) {

            return ValidadorCampos::error("La hora de la cita no es válida. Use el formato HH:MM (24 horas).");

        }


        /*
         * ------------------------------------------------------
         * SI LA CITA ES HOY, LA HORA NO PUEDE HABER PASADO
         * ------------------------------------------------------
         */

        $conservaHorarioActual = $conservaFechaActual
            && substr((string) $citaActual["horaCita"], 0, 5) === substr($horaCita, 0, 5);

        if (
            $fechaCita === $hoy->format("Y-m-d") &&
            $horaCita <= date("H:i:s") &&
            !$conservaHorarioActual
        ) {

            return ValidadorCampos::error(
                "La hora de la cita ya pasó. Para hoy seleccione una hora posterior a las " . date("H:i") . "."
            );

        }


        /*
         * ------------------------------------------------------
         * VALIDAR PACIENTE Y OBTENER SU MEDICO ASIGNADO
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esId($valores["idPaciente"])) {

            return ValidadorCampos::error("Debe seleccionar un paciente válido.");

        }

        try {

            $paciente = $this->pacienteRepository->obtenerPorId((int) $valores["idPaciente"]);

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "No fue posible verificar el paciente seleccionado.")
            );

        }

        if ($paciente === false) {

            return ValidadorCampos::error(
                "El paciente seleccionado ya no existe. Actualice la página y seleccione otro."
            );

        }


        /*
         * ------------------------------------------------------
         * ORGANIZAR LOS DATOS DE LA CITA
         * ------------------------------------------------------
         */

        return [

            "exito" => true,

            "datos" => [

                "fechaCita" => $fechaCita,

                "horaCita" => $horaCita,

                "idPaciente" => (int) $paciente["idPaciente"],

                "idMedico" => (int) $paciente["idMedico"]

            ]

        ];

    }

}

?>
