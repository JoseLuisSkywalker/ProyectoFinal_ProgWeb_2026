<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/MedicoRepositoryInterface.php";

class MedicoController {

    /*
     * ----------------------------------------------------------
     * EL CONTROLADOR DEPENDE DE LA INTERFAZ, NO DE LA CLASE
     * CONCRETA (INVERSION DE DEPENDENCIAS)
     * ----------------------------------------------------------
     */

    private MedicoRepositoryInterface $medicoRepository;


    /*
     * ==========================================================
     * CONSTRUCTOR
     * ==========================================================
     * Si no se recibe un repositorio, se solicita a la fabrica.
     */

    public function __construct(?MedicoRepositoryInterface $medicoRepository = null) {

        $this->medicoRepository = $medicoRepository
            ?? RepositoryFactory::crearMedicoRepository();

    }


    /*
     * ==========================================================
     * REGISTRAR MEDICO
     * ==========================================================
     */

    public function registrarMedico($datos) {

        /*
         * ------------------------------------------------------
         * VALIDAR Y LIMPIAR LOS DATOS DEL MEDICO
         * ------------------------------------------------------
         */

        $validacion = $this->validarDatosMedico($datos);

        if ($validacion["exito"] === false) {

            return $validacion;

        }

        $datosMedico = $validacion["datos"];


        /*
         * ------------------------------------------------------
         * EJECUTAR REGISTRO MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

            $idMedico = $this->medicoRepository->registrar($datosMedico);

            return [

                "exito" => true,

                "mensaje" => "El medico se registro correctamente.",

                "idMedico" => $idMedico

            ];

        } catch (PDOException $error) {

            return [

                "exito" => false,

                "mensaje" => "Ocurrio un error al registrar el medico."

            ];

        }

    }


    /*
     * ==========================================================
     * CONSULTAR TODOS LOS MEDICOS
     * ==========================================================
     */

    public function obtenerMedicos() {

        try {

            $medicos = $this->medicoRepository->obtenerTodos();

            return $medicos;

        } catch (PDOException $error) {

            return [];

        }

    }


    /*
     * ==========================================================
     * BUSCAR MEDICOS
     * ==========================================================
     */

    public function buscarMedicos($termino) {

        try {

            $medicos = $this->medicoRepository->buscar($termino);

            return $medicos;

        } catch (PDOException $error) {

            return [];

        }

    }


    /*
     * ==========================================================
     * CONSULTAR UN MEDICO POR SU ID
     * ==========================================================
     * Devuelve el arreglo del medico o null si no existe.
     */

    public function obtenerMedicoPorId($id) {

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {

            return null;

        }

        try {

            $medico = $this->medicoRepository->obtenerPorId((int) $id);

            return $medico !== false ? $medico : null;

        } catch (PDOException $error) {

            return null;

        }

    }


    /*
     * ==========================================================
     * ACTUALIZAR MEDICO
     * ==========================================================
     */

    public function actualizarMedico($id, $datos) {

        /*
         * ------------------------------------------------------
         * VALIDAR EL ID DEL MEDICO
         * ------------------------------------------------------
         */

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {

            return [
                "exito" => false,
                "mensaje" => "El identificador del medico no es valido."
            ];

        }

        $id = (int) $id;


        /*
         * ------------------------------------------------------
         * VALIDAR Y LIMPIAR LOS DATOS DEL MEDICO
         * (MISMAS REGLAS QUE EN EL REGISTRO)
         * ------------------------------------------------------
         */

        $validacion = $this->validarDatosMedico($datos);

        if ($validacion["exito"] === false) {

            return $validacion;

        }

        $datosMedico = $validacion["datos"];


        /*
         * ------------------------------------------------------
         * EJECUTAR ACTUALIZACION MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

            /*
             * Verificar que el medico exista. Se revisa antes porque
             * UPDATE devuelve 0 filas tambien cuando no hubo cambios.
             */

            if ($this->medicoRepository->obtenerPorId($id) === false) {

                return [
                    "exito" => false,
                    "mensaje" => "El medico que intenta modificar no existe."
                ];

            }

            $this->medicoRepository->actualizar($id, $datosMedico);

            return [

                "exito" => true,

                "mensaje" => "El medico se modifico correctamente.",

                "idMedico" => $id

            ];

        } catch (PDOException $error) {

            return [

                "exito" => false,

                "mensaje" => "Ocurrio un error al modificar el medico."

            ];

        }

    }


    /*
     * ==========================================================
     * ELIMINAR MEDICO
     * ==========================================================
     * Nota: por la llave foranea con ON DELETE CASCADE, al
     * eliminar un medico tambien se eliminan sus pacientes y
     * las citas de esos pacientes.
     */

    public function eliminarMedico($id) {

        /*
         * ------------------------------------------------------
         * VALIDAR EL ID DEL MEDICO
         * ------------------------------------------------------
         */

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {

            return [
                "exito" => false,
                "mensaje" => "El identificador del medico no es valido."
            ];

        }

        $id = (int) $id;


        /*
         * ------------------------------------------------------
         * EJECUTAR ELIMINACION MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

            $filasEliminadas = $this->medicoRepository->eliminar($id);

            if ($filasEliminadas === 0) {

                return [
                    "exito" => false,
                    "mensaje" => "El medico que intenta eliminar no existe."
                ];

            }

            return [

                "exito" => true,

                "mensaje" => "El medico se elimino correctamente.",

                "idMedico" => $id

            ];

        } catch (PDOException $error) {

            return [

                "exito" => false,

                "mensaje" => "Ocurrio un error al eliminar el medico."

            ];

        }

    }


    /*
     * ==========================================================
     * VALIDAR DATOS DEL MEDICO
     * ==========================================================
     * Reglas compartidas por el registro y la modificacion.
     * Devuelve ["exito" => false, "mensaje" => ...] si hay un
     * error, o ["exito" => true, "datos" => [...]] si todo es
     * correcto.
     */

    private function validarDatosMedico($datos) {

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
         * OBTENER LOS DATOS DEL MEDICO
         * ------------------------------------------------------
         */

        $nombre = trim($datos["nombre"] ?? "");

        $primerApellido = trim($datos["primerApellido"] ?? "");

        $segundoApellido = trim($datos["segundoApellido"] ?? "");

        $numeroDepartamento = $datos["numeroDepartamento"] ?? "";

        $ciudad = trim($datos["ciudad"] ?? "");

        $calle = trim($datos["calle"] ?? "");

        $numeroDomicilio = $datos["numeroDomicilio"] ?? "";

        $telefono = trim($datos["telefono"] ?? "");


        /*
         * ------------------------------------------------------
         * VALIDAR CAMPOS OBLIGATORIOS
         * ------------------------------------------------------
         */

        if (
            $nombre === "" ||
            $primerApellido === "" ||
            $segundoApellido === "" ||
            $numeroDepartamento === "" ||
            $ciudad === "" ||
            $calle === "" ||
            $numeroDomicilio === "" ||
            $telefono === ""
        ) {

            return [
                "exito" => false,
                "mensaje" => "Todos los campos son obligatorios."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR LONGITUD DE CAMPOS DE TEXTO
         * ------------------------------------------------------
         */

        if (
            strlen($nombre) > 45 ||
            strlen($primerApellido) > 45 ||
            strlen($segundoApellido) > 45 ||
            strlen($ciudad) > 45 ||
            strlen($calle) > 45
        ) {

            return [
                "exito" => false,
                "mensaje" => "Los campos de texto no deben superar los 45 caracteres."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR NUMERO DE DEPARTAMENTO
         * ------------------------------------------------------
         */

        if (
            filter_var($numeroDepartamento, FILTER_VALIDATE_INT) === false ||
            $numeroDepartamento <= 0
        ) {

            return [
                "exito" => false,
                "mensaje" => "El numero de departamento debe ser un entero positivo."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR NUMERO DEL DOMICILIO
         * ------------------------------------------------------
         */

        if (
            filter_var($numeroDomicilio, FILTER_VALIDATE_INT) === false ||
            $numeroDomicilio <= 0
        ) {

            return [
                "exito" => false,
                "mensaje" => "El numero del domicilio debe ser un entero positivo."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR TELEFONO
         * ------------------------------------------------------
         */

        if (!preg_match("/^[0-9]{10}$/", $telefono)) {

            return [
                "exito" => false,
                "mensaje" => "El telefono debe contener exactamente 10 digitos."
            ];

        }


        /*
         * ------------------------------------------------------
         * ORGANIZAR LOS DATOS DEL MEDICO
         * ------------------------------------------------------
         */

        return [

            "exito" => true,

            "datos" => [

                "nombre" => $nombre,

                "primerApellido" => $primerApellido,

                "segundoApellido" => $segundoApellido,

                "numeroDepartamento" => (int) $numeroDepartamento,

                "ciudad" => $ciudad,

                "calle" => $calle,

                "numeroDomicilio" => (int) $numeroDomicilio,

                "telefono" => $telefono

            ]

        ];

    }

}

?>
