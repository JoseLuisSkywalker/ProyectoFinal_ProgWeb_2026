<?php

/*
 * ==========================================================
 * CONTRATO DEL REPOSITORIO DEL DASHBOARD
 * ==========================================================
 */

interface DashboardRepositoryInterface {

    /*
     * ==========================================================
     * RESUMEN (TARJETAS) + MEDICOS CON MAS CITAS
     * ==========================================================
     * El procedimiento sp_resumen_dashboard los lee dentro de
     * una misma transacción SQL para que los números de las
     * tarjetas y de la gráfica coincidan.
     */

    public function obtenerResumen($limiteMedicos);


    /*
     * ==========================================================
     * PROXIMAS CITAS (VISTA vw_proximas_citas)
     * ==========================================================
     */

    public function obtenerProximasCitas($limite);


    /*
     * ==========================================================
     * ACTIVIDAD RECIENTE (BITACORA LLENADA POR TRIGGERS)
     * ==========================================================
     */

    public function obtenerActividadReciente($limite);


    /*
     * ==========================================================
     * DEPURAR BITACORA (PROCEDIMIENTO CON TRANSACCION)
     * ==========================================================
     * Regresa cuántos movimientos se eliminaron.
     */

    public function depurarBitacora($dias);


    /*
     * ==========================================================
     * CONSULTA DE CITA PARA PACIENTES (INVITADO)
     * ==========================================================
     * Regresa la cita solo si todos los datos coinciden;
     * si no, regresa null.
     */

    public function buscarCitaPaciente($numCita, $nombre, $primerApellido, $segundoApellido, $fechaNacimiento);

}

?>
