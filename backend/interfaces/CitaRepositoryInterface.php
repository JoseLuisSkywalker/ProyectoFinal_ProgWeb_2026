<?php

interface CitaRepositoryInterface {

    /*
     * ==========================================================
     * CONSULTAR TODAS LAS CITAS
     * ==========================================================
     */

    public function obtenerTodos();


    /*
     * ==========================================================
     * BUSCAR CITAS
     * ==========================================================
     */

    public function buscar($termino);


    /*
     * ==========================================================
     * CONSULTAR UNA CITA POR SU NUMERO
     * ==========================================================
     */

    public function obtenerPorId($id);


    /*
     * ==========================================================
     * VERIFICAR SI EL MEDICO YA TIENE UNA CITA EN ESE HORARIO
     * ==========================================================
     */

    public function existeCitaEnHorario($fechaCita, $horaCita, $idMedico, $excluirNumCita = null);


    /*
     * ==========================================================
     * REGISTRAR UNA CITA
     * ==========================================================
     */

    public function registrar($datos);


    /*
     * ==========================================================
     * ACTUALIZAR INFORMACION DE UNA CITA
     * ==========================================================
     */

    public function actualizar($id, $datos);


    /*
     * ==========================================================
     * ELIMINAR UNA CITA
     * ==========================================================
     */

    public function eliminar($id);

}

?>
