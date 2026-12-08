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
     * ACTUALIZAR (BLOQUEO OPTIMISTA)
     * ==========================================================
     * $version es la versión que el usuario tenía al abrir el
     * formulario. Regresa 0 si otro usuario ya lo modificó.
     */

    public function actualizar($id, $datos, $version);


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