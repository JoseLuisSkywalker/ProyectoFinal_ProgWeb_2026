<?php

interface MedicoRepositoryInterface {

    /*
     * ==========================================================
     * CONSULTAR TODOS LOS MEDICOS
     * ==========================================================
     */

    public function obtenerTodos();


    /*
     * ==========================================================
     * CONSULTAR UN MEDICO POR SU ID
     * ==========================================================
     */

    public function obtenerPorId($id);


    /*
     * ==========================================================
     * REGISTRAR UN MEDICO
     * ==========================================================
     */

    public function registrar($datos);


    /*
     * ==========================================================
     * ACTUALIZAR INFORMACION DE UN MEDICO
     * ==========================================================
     */

    public function actualizar($id, $datos);


    /*
     * ==========================================================
     * ELIMINAR UN MEDICO
     * ==========================================================
     */

    public function eliminar($id);

}

?>