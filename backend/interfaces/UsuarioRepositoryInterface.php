<?php

interface UsuarioRepositoryInterface {

    /*
     * ==========================================================
     * BUSCAR UN USUARIO POR SU NOMBRE DE USUARIO
     * ==========================================================
     * Debe incluir la columna calculada "bloqueado" (1/0).
     */

    public function obtenerPorUsuario($usuario);


    /*
     * ==========================================================
     * BUSCAR UN USUARIO POR SU ID
     * ==========================================================
     */

    public function obtenerPorId($idUsuario);


    /*
     * ==========================================================
     * VALIDAR CONTRASEÑA (SE ENCRIPTA Y COMPARA EN MYSQL)
     * ==========================================================
     */

    public function validarPassword($idUsuario, $password);


    /*
     * ==========================================================
     * REGISTRAR UN USUARIO (ADMIN O MEDICO)
     * ==========================================================
     */

    public function registrar($datos);


    /*
     * ==========================================================
     * SUMAR UN INTENTO FALLIDO (OPERACION ATOMICA)
     * ==========================================================
     */

    public function registrarIntentoFallido($idUsuario, $maxIntentos, $minutosBloqueo);


    /*
     * ==========================================================
     * REINICIAR INTENTOS Y GUARDAR ULTIMO ACCESO
     * ==========================================================
     */

    public function registrarAccesoExitoso($idUsuario);


    /*
     * ==========================================================
     * VERIFICAR SI YA EXISTE EL ADMINISTRADOR
     * ==========================================================
     */

    public function existeAdmin();


    /*
     * ==========================================================
     * INVALIDAR LOS TOKENS EMITIDOS (CERRAR SESION)
     * ==========================================================
     */

    public function incrementarVersionToken($idUsuario);

}

?>
