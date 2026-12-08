<?php

require_once __DIR__ . "/../config/ConexionBD.php";
require_once __DIR__ . "/../interfaces/DashboardRepositoryInterface.php";

class DashboardRepository implements DashboardRepositoryInterface {

    private $conexion = null;


    /*
     * ==========================================================
     * OBTENER LA CONEXION PDO (SINGLETON)
     * ==========================================================
     */

    private function conexion() {

        if ($this->conexion === null) {

            $this->conexion = ConexionBDWellmeadows::getInstancia()->getConexion();

        }

        return $this->conexion;

    }


    /*
     * ==========================================================
     * RESUMEN + MEDICOS CON MAS CITAS
     * ==========================================================
     * TRANSACCION SQL 1: vive dentro del procedimiento
     * sp_resumen_dashboard (START TRANSACTION ... COMMIT).
     * PHP solo hace CALL y lee los 2 resultados que devuelve:
     *   1. Números de las tarjetas
     *   2. Médicos con más citas (vista vw_medicos_mas_citas)
     */

    public function obtenerResumen($limiteMedicos) {

        $consulta = $this->conexion()->prepare("CALL sp_resumen_dashboard(:limite)");

        $consulta->bindValue(":limite", (int) $limiteMedicos, PDO::PARAM_INT);

        $consulta->execute();

        $resumen = $consulta->fetch();

        $consulta->nextRowset();

        $medicos = $consulta->fetchAll();

        // Un CALL devuelve un resultado extra: se libera antes de seguir.
        $consulta->closeCursor();

        return [

            "resumen" => $resumen ?: [],

            "medicos" => $medicos

        ];

    }


    /*
     * ==========================================================
     * PROXIMAS CITAS
     * ==========================================================
     */

    public function obtenerProximasCitas($limite) {

        $consulta = $this->conexion()->prepare(
            "SELECT numCita, fechaCita, horaCita, nombrePaciente, edadPaciente,
                    nombreMedico, numeroDepartamento
             FROM vw_proximas_citas
             ORDER BY fechaCita ASC, horaCita ASC
             LIMIT :limite"
        );

        $consulta->bindValue(":limite", (int) $limite, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->fetchAll();

    }


    /*
     * ==========================================================
     * ACTIVIDAD RECIENTE
     * ==========================================================
     */

    public function obtenerActividadReciente($limite) {

        $consulta = $this->conexion()->prepare(
            "SELECT b.accion, b.numCita, b.fechaCita,
                    DATE_FORMAT(b.horaCita, '%H:%i') AS horaCita,
                    b.fechaMovimiento,
                    TIMESTAMPDIFF(SECOND, b.fechaMovimiento, NOW()) AS segundosTranscurridos,
                    COALESCE(CONCAT(p.nombre, ' ', p.primerApellido), CONCAT('Paciente #', b.idPaciente)) AS nombrePaciente,
                    COALESCE(CONCAT(m.nombre, ' ', m.primerApellido), CONCAT('Médico #', b.idMedico)) AS nombreMedico
             FROM BitacoraCitas b
             LEFT JOIN Pacientes p ON p.idPaciente = b.idPaciente
             LEFT JOIN Medicos m   ON m.idMedico   = b.idMedico
             ORDER BY b.fechaMovimiento DESC, b.idBitacora DESC
             LIMIT :limite"
        );

        $consulta->bindValue(":limite", (int) $limite, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->fetchAll();

    }


    /*
     * ==========================================================
     * DEPURAR BITACORA
     * ==========================================================
     * TRANSACCION SQL 2: vive dentro del procedimiento
     * sp_depurar_bitacora (START TRANSACTION ... COMMIT / ROLLBACK).
     */

    public function depurarBitacora($dias) {

        $conexion = $this->conexion();

        $consulta = $conexion->prepare("CALL sp_depurar_bitacora(:dias, @eliminados)");

        $consulta->bindValue(":dias", (int) $dias, PDO::PARAM_INT);

        $consulta->execute();

        $consulta->closeCursor();

        return (int) $conexion->query("SELECT @eliminados")->fetchColumn();

    }

    /*
     * ==========================================================
     * CONSULTA DE CITA PARA PACIENTES (INVITADO)
     * ==========================================================
     * Solo regresa la cita si TODOS los datos coinciden con el
     * paciente de esa cita (como una "CURP"). Si algo no
     * coincide regresa null, sin decir qué dato falló.
     * No regresa datos del paciente, solo los de la cita.
     */

    public function buscarCitaPaciente($numCita, $nombre, $primerApellido, $segundoApellido, $fechaNacimiento) {

        $consulta = $this->conexion()->prepare(
            "SELECT c.fechaCita,
                    DATE_FORMAT(c.horaCita, '%H:%i') AS horaCita,
                    CONCAT(m.nombre, ' ', m.primerApellido, ' ', m.segundoApellido) AS nombreMedico,
                    m.numeroDepartamento,
                    (TIMESTAMP(c.fechaCita, c.horaCita) >= NOW()) AS pendiente
             FROM Citas c
             INNER JOIN Pacientes p ON p.idPaciente = c.idPaciente
             INNER JOIN Medicos m   ON m.idMedico   = c.idMedico
             WHERE c.numCita = :numCita
             AND p.nombre = :nombre
             AND p.primerApellido = :primerApellido
             AND p.segundoApellido = :segundoApellido
             AND p.fechaNacimiento = :fechaNacimiento
             LIMIT 1"
        );

        $consulta->bindValue(":numCita", (int) $numCita, PDO::PARAM_INT);

        $consulta->bindValue(":nombre", $nombre);

        $consulta->bindValue(":primerApellido", $primerApellido);

        $consulta->bindValue(":segundoApellido", $segundoApellido);

        $consulta->bindValue(":fechaNacimiento", $fechaNacimiento);

        $consulta->execute();

        $cita = $consulta->fetch();

        return $cita ?: null;

    }

}

?>
