<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/CitaRepositoryInterface.php";
require_once __DIR__ . "/../interfaces/PacienteRepositoryInterface.php";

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

                "mensaje" => "La cita se registro correctamente.",

                "numCita" => $numCita

            ];

        } catch (PDOException $error) {

            if ($error->getCode() === "23000") {

                return $this->respuestaHorarioOcupado();

            }

            return [

                "exito" => false,

                "mensaje" => "Ocurrio un error al registrar la cita."

            ];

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

            return [];

        }

    }


    /*
     * ==========================================================
     * BUSCAR CITAS
     * ==========================================================
     */

    public function buscarCitas($termino) {

        try {

            return $this->citaRepository->buscar($termino);

        } catch (PDOException $error) {

            return [];

        }

    }


    /*
     * ==========================================================
     * CONSULTAR UNA CITA POR SU NUMERO
     * ==========================================================    
     */

    public function obtenerCitaPorId($id) {

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {

            return null;

        }

        try {

            $cita = $this->citaRepository->obtenerPorId((int) $id);

            return $cita !== false ? $cita : null;

        } catch (PDOException $error) {

            return null;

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

            return [];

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

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {

            return [
                "exito" => false,
                "mensaje" => "El numero de cita no es valido."
            ];

        }

        $id = (int) $id;


        try {

            /*
             * --------------------------------------------------
             * VERIFICAR QUE LA CITA EXISTA
             * -------------------------------------------------
             */

            $citaActual = $this->citaRepository->obtenerPorId($id);

            if ($citaActual === false) {

                return [
                    "exito" => false,
                    "mensaje" => "La cita que intenta modificar no existe."
                ];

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

            $this->citaRepository->actualizar($id, $datosCita);

            return [

                "exito" => true,

                "mensaje" => "La cita se modifico correctamente.",

                "numCita" => $id

            ];

        } catch (PDOException $error) {

            if ($error->getCode() === "23000") {

                return $this->respuestaHorarioOcupado();

            }

            return [

                "exito" => false,

                "mensaje" => "Ocurrio un error al modificar la cita."

            ];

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

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {

            return [
                "exito" => false,
                "mensaje" => "El numero de cita no es valido."
            ];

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

                return [
                    "exito" => false,
                    "mensaje" => "La cita que intenta eliminar no existe."
                ];

            }

            return [

                "exito" => true,

                "mensaje" => "La cita se elimino correctamente.",

                "numCita" => $id

            ];

        } catch (PDOException $error) {

            return [

                "exito" => false,

                "mensaje" => "Ocurrio un error al eliminar la cita."

            ];

        }

    }


    /*
     * ==========================================================
     * RESPUESTA CUANDO EL HORARIO YA ESTA OCUPADO
     * ==========================================================
     */

    private function respuestaHorarioOcupado() {

        return [
            "exito" => false,
            "mensaje" => "El medico ya tiene una cita registrada en esa fecha y hora. Seleccione otro horario."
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

            return [
                "exito" => false,
                "mensaje" => "Los datos recibidos no son validos."
            ];

        }


        /*
         * ------------------------------------------------------
         * OBTENER LOS DATOS DE LA CITA
         * ------------------------------------------------------
         */

        $fechaCita = trim($datos["fechaCita"] ?? "");

        $horaCita = trim($datos["horaCita"] ?? "");

        $idPaciente = $datos["idPaciente"] ?? "";


        /*
         * ------------------------------------------------------
         * VALIDAR CAMPOS OBLIGATORIOS
         * ------------------------------------------------------
         */

        if ($fechaCita === "" || $horaCita === "" || $idPaciente === "") {

            return [
                "exito" => false,
                "mensaje" => "Todos los campos son obligatorios."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR FECHA DE LA CITA (AAAA-MM-DD, NO PASADA)
         * ------------------------------------------------------
         */

        $fecha = DateTime::createFromFormat("!Y-m-d", $fechaCita);

        if ($fecha === false || $fecha->format("Y-m-d") !== $fechaCita) {

            return [
                "exito" => false,
                "mensaje" => "La fecha de la cita no es valida."
            ];

        }

        $conservaFechaActual = $citaActual !== null
            && $citaActual["fechaCita"] === $fechaCita;

        if ($fecha < new DateTime("today") && !$conservaFechaActual) {

            return [
                "exito" => false,
                "mensaje" => "La fecha de la cita no puede ser anterior a hoy."
            ];

        }

        if ((int) $fecha->format("Y") > (int) date("Y") + 5) {

            return [
                "exito" => false,
                "mensaje" => "La fecha de la cita es demasiado lejana."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR HORA DE LA CITA (HH:MM, 24 HORAS)
         * ------------------------------------------------------
         */

        if (preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/", $horaCita) !== 1) {

            return [
                "exito" => false,
                "mensaje" => "La hora de la cita no es valida."
            ];

        }

        $horaCita = substr($horaCita, 0, 5) . ":00";


        /*
         * ------------------------------------------------------
         * VALIDAR PACIENTE Y OBTENER SU MEDICO ASIGNADO
         * ------------------------------------------------------
         */

        if (filter_var($idPaciente, FILTER_VALIDATE_INT) === false || (int) $idPaciente <= 0) {

            return [
                "exito" => false,
                "mensaje" => "Debe seleccionar un paciente valido."
            ];

        }

        try {

            $paciente = $this->pacienteRepository->obtenerPorId((int) $idPaciente);

        } catch (PDOException $error) {

            return [
                "exito" => false,
                "mensaje" => "No fue posible verificar el paciente seleccionado."
            ];

        }

        if ($paciente === false) {

            return [
                "exito" => false,
                "mensaje" => "El paciente seleccionado no existe."
            ];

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
