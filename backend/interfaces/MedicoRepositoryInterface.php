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
     * BUSCAR MEDICOS
     * ==========================================================
     */

    public function buscar($termino);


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


    /*
     * ==========================================================
     * VERIFICAR SI YA EXISTE UN REGISTRO DUPLICADO
     * ==========================================================
     * $excluirId permite ignorar el propio registro cuando
     * se esta modificando.
     */

    public function existeDuplicado($datos, $excluirId = null);

}

?>