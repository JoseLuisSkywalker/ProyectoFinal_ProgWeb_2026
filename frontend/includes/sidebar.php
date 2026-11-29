<?php

// Identificar la página actual.

$rutaActual = $_SERVER['PHP_SELF'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">

    <link rel="stylesheet" href="assets/estilos.css">
    
    <title>include sidebar</title>
</head>
<body>

<!-- ========================================
     MENÚ LATERAL
======================================== -->
<aside class="sidebar" id="sidebar">
<!-- LOGOTIPO -->

<div class="logo">

    <div class="logo-imagen">

        <img src="assets/img/logo.png"
             alt="Logotipo Wellmeadows Hospital">

    </div>

</div>


<!-- NAVEGACIÓN -->

<nav class="menu">

    <p class="menu-titulo">MENÚ PRINCIPAL</p>


    <!-- DASHBOARD -->

    <a href="../frontend/index.php"
       class="menu-opcion <?php echo (strpos($rutaActual, '/views/') === false && basename($rutaActual) == 'index.php') ? 'activo' : ''; ?>">

        <span class="icono">▦</span>

        Dashboard

    </a>


    <!-- MÉDICOS -->

    <a href="../frontend/vista_medicos.php"
       class="menu-opcion <?php echo (strpos($rutaActual, '/medicos/') !== false) ? 'activo' : ''; ?>">

        <span class="icono">⚕</span>

        Médicos

    </a>


    <!-- PACIENTES -->

    <a href="/Wellmeadows_Hospital/views/pacientes/index.php"
       class="menu-opcion <?php echo (strpos($rutaActual, '/pacientes/') !== false) ? 'activo' : ''; ?>">

        <span class="icono">♙</span>

        Pacientes

    </a>


    <!-- CITAS -->

    <a href="/Wellmeadows_Hospital/views/citas/index.php"
       class="menu-opcion <?php echo (strpos($rutaActual, '/citas/') !== false) ? 'activo' : ''; ?>">

        <span class="icono">▣</span>

        Citas

    </a>

</nav>




<!-- CERRAR SESIÓN -->

<div class="sidebar-logout">

    <form action="/Wellmeadows_Hospital/logout.php" method="POST">

        <button type="submit" class="boton-logout">

            <span class="icono">↪</span>

            Cerrar sesión

        </button>

    </form>

</div>
</aside>

    
</body>
</html>