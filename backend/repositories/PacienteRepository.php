<?php

require_once __DIR__ . "/../config/ConexionBD.php";
require_once __DIR__ . "/../interfaces/PacienteRepositoryInterface.php";

class PacienteRepository implements PacienteRepositoryInterface {

    private $conexion = null;


    /*
     * ----------------------------------------------------------
     * CONSULTA BASE: PACIENTE + NOMBRE DE SU MEDICO
     * ----------------------------------------------------------
     */

    private const SELECT_BASE = "SELECT
                    p.idPaciente,
                    p.nombre,
                    p.primerApellido,
                    p.segundoApellido,
                    p.telefono,
                    p.fechaNacimiento,
                    p.sexo,
                    p.estadoCivil,
                    p.fechaRegistro,
                    p.idMedico,
                    p.version,
                    CONCAT(m.nombre, ' ', m.primerApellido, ' ', m.segundoApellido) AS nombreMedico
                FROM Pacientes p
                INNER JOIN Medicos m ON m.idMedico = p.idMedico";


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
     * CONSULTAR TODOS LOS PACIENTES
     * ==========================================================
     */

    public function obtenerTodos() {

        $sql = self::SELECT_BASE . " ORDER BY p.idPaciente ASC";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll();

    }


    /*
     * ==========================================================
     * CONSULTAR UN PACIENTE POR SU ID
     * ==========================================================
     */

    public function obtenerPorId($id) {

        $sql = self::SELECT_BASE . " WHERE p.idPaciente = :idPaciente";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindParam(":idPaciente", $id, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->fetch();

    }


    /*
     * ==========================================================
     * BUSCAR PACIENTES
     * ==========================================================
     */

    public function buscar($termino) {

        $sql = self::SELECT_BASE . "
                WHERE CAST(p.idPaciente AS CHAR) LIKE :idPaciente
                OR p.nombre LIKE :nombre
                OR p.primerApellido LIKE :primerApellido
                OR p.segundoApellido LIKE :segundoApellido
                OR p.telefono LIKE :telefono
                OR CAST(p.idMedico AS CHAR) LIKE :idMedico
                OR CONCAT(m.nombre, ' ', m.primerApellido, ' ', m.segundoApellido) LIKE :nombreMedico
                ORDER BY p.idPaciente ASC";

        $consulta = $this->conexion()->prepare($sql);

        $parametro = "%" . $termino . "%";

        $consulta->bindValue(":idPaciente", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":nombre", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":primerApellido", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":segundoApellido", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":telefono", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":idMedico", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":nombreMedico", $parametro, PDO::PARAM_STR);

        $consulta->execute();

        return $consulta->fetchAll();

    }


    /*
     * ==========================================================
     * REGISTRAR UN PACIENTE
     * ==========================================================
     * fechaRegistro no se envia: la base de datos asigna la
     * fecha actual por defecto.
     */

    public function registrar($datos) {

        $sql = "INSERT INTO Pacientes (
                    nombre,
                    primerApellido,
                    segundoApellido,
                    telefono,
                    fechaNacimiento,
                    sexo,
                    estadoCivil,
                    idMedico
                ) VALUES (
                    :nombre,
                    :primerApellido,
                    :segundoApellido,
                    :telefono,
                    :fechaNacimiento,
                    :sexo,
                    :estadoCivil,
                    :idMedico
                )";

        $consulta = $this->conexion()->prepare($sql);

        $this->vincularDatos($consulta, $datos);

        $consulta->execute();

        return $this->conexion()->lastInsertId();

    }


    /*
     * ==========================================================
     * ACTUALIZAR INFORMACION DE UN PACIENTE
     * ==========================================================
     * fechaRegistro no se modifica.
     *
     * RACE CONDITION (BLOQUEO OPTIMISTA): solo se actualiza si
     * la versión sigue siendo la que el usuario vio al abrir el
     * formulario. Cada cambio sube la versión en 1, así que si
     * otro usuario guardó primero, rowCount() regresa 0.
     */

    public function actualizar($id, $datos, $version) {

        $sql = "UPDATE Pacientes SET
                    nombre = :nombre,
                    primerApellido = :primerApellido,
                    segundoApellido = :segundoApellido,
                    telefono = :telefono,
                    fechaNacimiento = :fechaNacimiento,
                    sexo = :sexo,
                    estadoCivil = :estadoCivil,
                    idMedico = :idMedico,
                    version = version + 1
                WHERE idPaciente = :idPaciente
                AND version = :version";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":idPaciente", $id, PDO::PARAM_INT);

        $consulta->bindValue(":version", $version, PDO::PARAM_INT);

        $this->vincularDatos($consulta, $datos);

        $consulta->execute();

        return $consulta->rowCount();

    }


    /*
     * ==========================================================
     * ELIMINAR UN PACIENTE
     * ==========================================================
     */

    public function eliminar($id) {

        $sql = "DELETE FROM Pacientes WHERE idPaciente = :idPaciente";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindParam(":idPaciente", $id, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->rowCount();

    }


    /*
     * ==========================================================
     * VINCULAR LOS DATOS DEL PACIENTE A LA CONSULTA
     * ==========================================================
     * Compartido por registrar() y actualizar().
     */

    private function vincularDatos($consulta, $datos) {

        $consulta->bindValue(":nombre", $datos["nombre"]);
        $consulta->bindValue(":primerApellido", $datos["primerApellido"]);
        $consulta->bindValue(":segundoApellido", $datos["segundoApellido"]);
        $consulta->bindValue(":telefono", $datos["telefono"]);
        $consulta->bindValue(":fechaNacimiento", $datos["fechaNacimiento"]);
        $consulta->bindValue(":sexo", $datos["sexo"]);

        if ($datos["estadoCivil"] === null) {

            $consulta->bindValue(":estadoCivil", null, PDO::PARAM_NULL);

        } else {

            $consulta->bindValue(":estadoCivil", $datos["estadoCivil"]);

        }

        $consulta->bindValue(":idMedico", $datos["idMedico"], PDO::PARAM_INT);

    }


    /*
     * ==========================================================
     * VERIFICAR SI YA EXISTE UN PACIENTE CON EL MISMO NOMBRE
     * COMPLETO Y FECHA DE NACIMIENTO
     * ==========================================================
     * $excluirId permite ignorar al propio paciente cuando se
     * esta modificando.
     */

    public function existeDuplicado($datos, $excluirId = null) {

        $sql = "SELECT COUNT(*) FROM Pacientes
                WHERE nombre = :nombre
                AND primerApellido = :primerApellido
                AND segundoApellido = :segundoApellido
                AND fechaNacimiento = :fechaNacimiento";

        if ($excluirId !== null) {

            $sql .= " AND idPaciente <> :excluirId";

        }

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":nombre", $datos["nombre"]);
        $consulta->bindValue(":primerApellido", $datos["primerApellido"]);
        $consulta->bindValue(":segundoApellido", $datos["segundoApellido"]);
        $consulta->bindValue(":fechaNacimiento", $datos["fechaNacimiento"]);

        if ($excluirId !== null) {

            $consulta->bindValue(":excluirId", $excluirId, PDO::PARAM_INT);

        }

        $consulta->execute();

        return (int) $consulta->fetchColumn() > 0;

    }

}

?>
