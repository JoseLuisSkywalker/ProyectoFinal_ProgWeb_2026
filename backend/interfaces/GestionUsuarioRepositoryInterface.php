<?php

/*
 * ==========================================================
 * INTERFAZ: GESTION DE CUENTAS (SOLO ADMINISTRADOR)
 * ==========================================================
 * Separada de UsuarioRepositoryInterface (Segregación de
 * Interfaces): el login no necesita estas operaciones y la
 * vista de cuentas no necesita las del login.
 */

interface GestionUsuarioRepositoryInterface {

    /*
     * ==========================================================
     * LISTAR LAS CUENTAS DE MEDICOS CON SU NOMBRE
     * ==========================================================
     * Debe incluir la columna calculada "bloqueado" (1/0).
     * Nunca devuelve la contraseña.
     */

    public function obtenerCuentasMedicos();


    /*
     * ==========================================================
     * RESTABLECER LA CONTRASEÑA DE UNA CUENTA DE MEDICO
     * ==========================================================
     * Guarda la nueva contraseña encriptada, desbloquea la
     * cuenta y cierra sus sesiones abiertas.
     * Devuelve true si se actualizó la cuenta.
     */

    public function restablecerPasswordMedico($idUsuario, $password);

}

?>
