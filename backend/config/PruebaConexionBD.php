<?php

require_once "ConexionBD.php";

try {

    $conexionBD = ConexionBDWellmeadows::getInstancia();

    $conexion = $conexionBD->getConexion();

    if ($conexion !== null) {

        echo "<h2>Conexion exitosa</h2>";

        echo "<p>La conexion con WellmeadowsHospital se establecio correctamente.</p>";

    }

} catch (PDOException $error) {

    echo "<h2>Error al conectar con MySQL</h2>";

    echo "<p>" . htmlspecialchars($error->getMessage()) . "</p>";

}

?>
