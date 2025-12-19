<!DOCTYPE html>
<html>
<head>
    <title>ERP PHP</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if (!empty($_SESSION['user'])): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

    <!-- LOGO -->
    <a class="navbar-brand" href="index.php">ERP</a>

    <!-- Toggle para móviles -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarERP">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarERP">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <!-- Dashboard -->
        <li class="nav-item">
          <a class="nav-link" href="index.php">Dashboard</a>
        </li>

        <!-- Compras (directo al CRUD de Tiendas) -->
        <li class="nav-item">
          <a class="nav-link" href="index.php?r=compras/tiendas">Tiendas</a>
        </li>

        <!-- Productos -->
        <li class="nav-item">
          <a class="nav-link" href="index.php?r=productos">Inventario</a>
        </li>

        <!-- Obras -->
        <li class="nav-item">
          <a class="nav-link" href="index.php?r=obras">Obras</a>
        </li>

        <!-- Finanzas -->
        <li class="nav-item">
          <a class="nav-link" href="index.php?r=finanzas">Finanzas</a>
        </li>

        <!-- RRHH con submenú -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            RRHH
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="index.php?r=rrhh/trabajadores">Trabajadores</a></li>
          </ul>
        </li>

      </ul>

      <!-- Usuario y logout -->
      <span class="navbar-text text-white me-3">
        Hola, <?= $_SESSION['user']['username'] ?>
      </span>

      <a href="index.php?r=logout" class="btn btn-outline-light">Salir</a>

    </div>

  </div>
</nav>
<?php endif; ?>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<div class="container mt-4">
    <?php require __DIR__ . '/' . $view . '.php'; ?>
</div>

</body>
</html>
