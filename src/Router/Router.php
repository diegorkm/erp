<?php

// Ruta solicitada
$uri = $_GET['r'] ?? 'dashboard';

// Rutas públicas
$publicRoutes = ['login'];

// Protección por sesión
if (!isset($_SESSION['user']) && !in_array($uri, $publicRoutes)) {
    require __DIR__ . '/../Modules/Auth/AuthController.php';
    (new AuthController())->login();
    exit;
}

switch ($uri) {

    // ====================================================
    // AUTH
    // ====================================================

    case 'login':
        require __DIR__ . '/../Modules/Auth/AuthController.php';
        (new AuthController())->login();
        break;

    case 'logout':
        require __DIR__ . '/../Modules/Auth/AuthController.php';
        (new AuthController())->logout();
        break;

    // ====================================================
    // DASHBOARD
    // ====================================================

    case 'dashboard':
        require __DIR__ . '/../Modules/Dashboard/DashboardController.php';
        (new DashboardController())->index();
        break;

    // ====================================================
    // COMPRAS
    // ====================================================

    case 'compras':
        require __DIR__ . '/../Views/compras/index.php';
        break;

    case 'compras/tiendas':
        require __DIR__ . '/../Modules/Compras/TiendaController.php';
        (new TiendaController())->index();
        break;

    case 'compras/tiendas/crear':
        require __DIR__ . '/../Modules/Compras/TiendaController.php';
        (new TiendaController())->crear();
        break;

    case 'compras/tiendas/editar':
        require __DIR__ . '/../Modules/Compras/TiendaController.php';
        (new TiendaController())->editar();
        break;

    case 'compras/tiendas/borrar':
        require __DIR__ . '/../Modules/Compras/TiendaController.php';
        (new TiendaController())->borrar();
        break;

    case 'compras/tiendas/items':
        require __DIR__ . '/../Modules/Compras/TiendaController.php';
        (new TiendaController())->items();
        break;

    case 'compras/tiendas/items/add':
        require __DIR__ . '/../Modules/Compras/TiendaController.php';
        (new TiendaController())->addItem();
        break;

    case 'compras/tiendas/items/borrar':
        require __DIR__ . '/../Modules/Compras/TiendaController.php';
        (new TiendaController())->borrarItem();
        break;

    // -----------------------------
    // FINANZAS
    // -----------------------------

    case 'finanzas':
        require __DIR__ . '/../Modules/Finanzas/FinanzasController.php';
        (new FinanzasController())->listar();
        break;


    case 'finanzas/crear':
        require __DIR__ . '/../Modules/Finanzas/FinanzasController.php';
        (new FinanzasController())->crear();
        break;

    case 'finanzas/editar':
        require __DIR__ . '/../Modules/Finanzas/FinanzasController.php';
        (new FinanzasController())->editar();
        break;

    case 'finanzas/borrar':
        require __DIR__ . '/../Modules/Finanzas/FinanzasController.php';
        (new FinanzasController())->borrar();
        break;


    // ====================================================
    // RRHH
    // ====================================================

    case 'rrhh':
        require __DIR__ . '/../Views/rrhh/index.php';
        break;

    case 'rrhh/trabajadores':
        require __DIR__ . '/../Modules/RRHH/TrabajadorController.php';
        (new TrabajadorController())->listar();
        break;

    case 'rrhh/trabajadores/crear':
        require __DIR__ . '/../Modules/RRHH/TrabajadorController.php';
        (new TrabajadorController())->crear();
        break;

    case 'rrhh/trabajadores/editar':
        require __DIR__ . '/../Modules/RRHH/TrabajadorController.php';
        (new TrabajadorController())->editar();
        break;

    case 'rrhh/trabajadores/borrar':
        require __DIR__ . '/../Modules/RRHH/TrabajadorController.php';
        (new TrabajadorController())->borrar();
        break;

    // ====================================================
    // PRODUCTOS
    // ====================================================

    case 'productos':
        require __DIR__ . '/../Modules/Productos/ProductoController.php';
        (new ProductoController())->index();
        break;

    case 'productos/crear':
        require __DIR__ . '/../Modules/Productos/ProductoController.php';
        (new ProductoController())->crear();
        break;

    case 'productos/editar':
        require __DIR__ . '/../Modules/Productos/ProductoController.php';
        (new ProductoController())->editar();
        break;

    case 'productos/borrar':
        require __DIR__ . '/../Modules/Productos/ProductoController.php';
        (new ProductoController())->borrar();
        break;

    // ====================================================
    // OBRAS
    // ====================================================

    case 'obras':
        require __DIR__ . '/../Modules/Obras/ObraController.php';
        (new ObraController())->index();
        break;

    case 'obras/form':
        require __DIR__ . '/../Modules/Obras/ObraController.php';
        (new ObraController())->form();
        break;

    case 'obras/detalle':
        require __DIR__ . '/../Modules/Obras/ObraController.php';
        (new ObraController())->detalle();
        break;
    
    case 'obras/materiales':
        require __DIR__ . '/../Modules/Obras/ObraController.php';
        (new ObraController())->materiales();
        break;

    case 'obras/addMaterial':
        require __DIR__ . '/../Modules/Obras/ObraController.php';
        (new ObraController())->addMaterial();
        break;

    case 'obras/borrar':
        require __DIR__ . '/../Modules/Obras/ObraController.php';
        (new ObraController())->borrar();
        break;

    // ====================================================
    // DEFAULT
    // ====================================================

    default:
        require __DIR__ . '/../Modules/Dashboard/DashboardController.php';
        (new DashboardController())->index();
        break;
}
