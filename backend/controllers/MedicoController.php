<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";

class MedicoController {

    private $medicoRepository;


    /*
     * ==========================================================
     * CONSTRUCTOR
     * ==========================================================
     */

    public function __construct() {

        $this->medicoRepository = RepositoryFactory::crearMedicoRepository();

    }


    /*
     * ==========================================================
     * REGISTRAR MEDICO
     * ==========================================================
     */

    public function registrarMedico($datos) {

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

        $datosMedico = [

            "nombre" => $nombre,

            "primerApellido" => $primerApellido,

            "segundoApellido" => $segundoApellido,

            "numeroDepartamento" => (int) $numeroDepartamento,

            "ciudad" => $ciudad,

            "calle" => $calle,

            "numeroDomicilio" => (int) $numeroDomicilio,

            "telefono" => $telefono

        ];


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

}

?>