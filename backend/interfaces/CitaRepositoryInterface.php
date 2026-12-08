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
     * ACTUALIZAR (BLOQUEO OPTIMISTA)
     * ==========================================================
     * $version es la versión que el usuario tenía al abrir el
     * formulario. Regresa 0 si otro usuario ya lo modificó.
     */

    public function actualizar($id, $datos, $version);


    /*
     * ==========================================================
     * ELIMINAR UNA CITA
     * ==========================================================
     */

    public function eliminar($id);

}

?>
