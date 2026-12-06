<?php

interface PacienteRepositoryInterface {

    /*
     * ==========================================================
     * CONSULTAR TODOS LOS PACIENTES
     * ==========================================================
     */

    public function obtenerTodos();


    /*
     * ==========================================================
     * BUSCAR PACIENTES
     * ==========================================================
     */

    public function buscar($termino);


    /*
     * ==========================================================
     * CONSULTAR UN PACIENTE POR SU ID
     * ==========================================================
     */

    public function obtenerPorId($id);


    /*
     * ==========================================================
     * REGISTRAR UN PACIENTE
     * ==========================================================
     */

    public function registrar($datos);


    /*
     * ==========================================================
     * ACTUALIZAR INFORMACION DE UN PACIENTE
     * ==========================================================
     */

    public function actualizar($id, $datos);


    /*
     * ==========================================================
     * ELIMINAR UN PACIENTE
     * ==========================================================
     */

    public function eliminar($id);

}

?>
