<?php

require_once __DIR__ . "/../config/ConexionBD.php";
require_once __DIR__ . "/../interfaces/CitaRepositoryInterface.php";

class CitaRepository implements CitaRepositoryInterface {

    private $conexion = null;


    /*
     * ----------------------------------------------------------
     * CONSULTA BASE: CITA + NOMBRE DEL PACIENTE Y DEL MEDICO
     * ----------------------------------------------------------
     */

    private const SELECT_BASE = "SELECT
                    c.numCita,
                    c.fechaCita,
                    DATE_FORMAT(c.horaCita, '%H:%i') AS horaCita,
                    c.idPaciente,
                    c.idMedico,
                    c.version,
                    CONCAT(p.nombre, ' ', p.primerApellido, ' ', p.segundoApellido) AS nombrePaciente,
                    CONCAT(m.nombre, ' ', m.primerApellido, ' ', m.segundoApellido) AS nombreMedico
                FROM Citas c
                INNER JOIN Pacientes p ON p.idPaciente = c.idPaciente
                INNER JOIN Medicos m ON m.idMedico = c.idMedico";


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
     * CONSULTAR TODAS LAS CITAS
     * ==========================================================
     */

    public function obtenerTodos() {

        $sql = self::SELECT_BASE . " ORDER BY c.fechaCita ASC, c.horaCita ASC, c.numCita ASC";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll();

    }


    /*
     * ==========================================================
     * CONSULTAR UNA CITA POR SU NUMERO
     * ==========================================================
     */

    public function obtenerPorId($id) {

        $sql = self::SELECT_BASE . " WHERE c.numCita = :numCita";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindParam(":numCita", $id, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->fetch();

    }


    /*
     * ==========================================================
     * BUSCAR CITAS
     * ==========================================================
     */

    public function buscar($termino) {

        $sql = self::SELECT_BASE . "
                WHERE CAST(c.numCita AS CHAR) LIKE :numCita
                OR CAST(c.fechaCita AS CHAR) LIKE :fechaCita
                OR DATE_FORMAT(c.fechaCita, '%d/%m/%Y') LIKE :fechaFormato
                OR CAST(c.idPaciente AS CHAR) LIKE :idPaciente
                OR CONCAT(p.nombre, ' ', p.primerApellido, ' ', p.segundoApellido) LIKE :nombrePaciente
                OR CAST(c.idMedico AS CHAR) LIKE :idMedico
                OR CONCAT(m.nombre, ' ', m.primerApellido, ' ', m.segundoApellido) LIKE :nombreMedico
                ORDER BY c.fechaCita ASC, c.horaCita ASC, c.numCita ASC";

        $consulta = $this->conexion()->prepare($sql);

        $parametro = "%" . $termino . "%";

        $consulta->bindValue(":numCita", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":fechaCita", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":fechaFormato", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":idPaciente", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":nombrePaciente", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":idMedico", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":nombreMedico", $parametro, PDO::PARAM_STR);

        $consulta->execute();

        return $consulta->fetchAll();

    }


    /*
     * ==========================================================
     * VERIFICAR SI EL MEDICO YA TIENE UNA CITA EN ESE HORARIO
     * ==========================================================
     */

    public function existeCitaEnHorario($fechaCita, $horaCita, $idMedico, $excluirNumCita = null) {

        $sql = "SELECT COUNT(*) FROM Citas
                WHERE fechaCita = :fechaCita
                AND horaCita = :horaCita
                AND idMedico = :idMedico";

        if ($excluirNumCita !== null) {

            $sql .= " AND numCita <> :excluirNumCita";

        }

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":fechaCita", $fechaCita);

        $consulta->bindValue(":horaCita", $horaCita);

        $consulta->bindValue(":idMedico", $idMedico, PDO::PARAM_INT);

        if ($excluirNumCita !== null) {

            $consulta->bindValue(":excluirNumCita", $excluirNumCita, PDO::PARAM_INT);

        }

        $consulta->execute();

        return (int) $consulta->fetchColumn() > 0;

    }


    /*
     * ==========================================================
     * REGISTRAR UNA CITA
     * ==========================================================
     */

    public function registrar($datos) {

        $sql = "INSERT INTO Citas (
                    fechaCita,
                    horaCita,
                    idPaciente,
                    idMedico
                ) VALUES (
                    :fechaCita,
                    :horaCita,
                    :idPaciente,
                    :idMedico
                )";

        $consulta = $this->conexion()->prepare($sql);

        $this->vincularDatos($consulta, $datos);

        $consulta->execute();

        return $this->conexion()->lastInsertId();

    }


    /*
     * ==========================================================
     * ACTUALIZAR INFORMACION DE UNA CITA
     * ==========================================================
     * RACE CONDITION (BLOQUEO OPTIMISTA): solo se actualiza si
     * la versión sigue siendo la que el usuario vio al abrir el
     * formulario. Cada cambio sube la versión en 1, así que si
     * otro usuario guardó primero, rowCount() regresa 0.
     */

    public function actualizar($id, $datos, $version) {

        $sql = "UPDATE Citas SET
                    fechaCita = :fechaCita,
                    horaCita = :horaCita,
                    idPaciente = :idPaciente,
                    idMedico = :idMedico,
                    version = version + 1
                WHERE numCita = :numCita
                AND version = :version";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":numCita", $id, PDO::PARAM_INT);

        $consulta->bindValue(":version", $version, PDO::PARAM_INT);

        $this->vincularDatos($consulta, $datos);

        $consulta->execute();

        return $consulta->rowCount();

    }


    /*
     * ==========================================================
     * ELIMINAR UNA CITA
     * ==========================================================
     */

    public function eliminar($id) {

        $sql = "DELETE FROM Citas WHERE numCita = :numCita";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindParam(":numCita", $id, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->rowCount();

    }


    /*
     * ==========================================================
     * VINCULAR LOS DATOS DE LA CITA A LA CONSULTA
     * ==========================================================
     */

    private function vincularDatos($consulta, $datos) {

        $consulta->bindValue(":fechaCita", $datos["fechaCita"]);
        $consulta->bindValue(":horaCita", $datos["horaCita"]);
        $consulta->bindValue(":idPaciente", $datos["idPaciente"], PDO::PARAM_INT);
        $consulta->bindValue(":idMedico", $datos["idMedico"], PDO::PARAM_INT);

    }

}

?>
