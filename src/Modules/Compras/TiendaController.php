<?php

require_once __DIR__ . '/TiendaModel.php';
require_once __DIR__ . '/../Productos/ProductoModel.php';
require_once __DIR__ . '/../../Core/Controller.php';

class TiendaController extends Controller {

    public function index() {
        $tiendas = TiendaModel::all();
        $this->view('compras/tiendas_listar', compact('tiendas'));
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            TiendaModel::create($nombre);
            header("Location: index.php?r=compras/tiendas");
            exit;
        }
        $this->view('compras/tiendas_crear');
    }

    public function editar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $tienda = TiendaModel::find($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            TiendaModel::update($id, $nombre);
            header("Location: index.php?r=compras/tiendas");
            exit;
        }

        $this->view('compras/tiendas_editar', compact('tienda'));
    }

    public function items() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $tienda = TiendaModel::find($id);
        $items = TiendaModel::getItems($id);
        $productos = ProductoModel::all();

        $this->view('compras/tiendas_items', compact('tienda', 'items', 'productos'));
    }

    public function addItem() {
        $tienda_id = isset($_POST['tienda_id']) ? (int)$_POST['tienda_id'] : 0;
        $producto_id = isset($_POST['producto_id']) ? (int)$_POST['producto_id'] : 0;
        $precio = isset($_POST['precio']) ? (float)$_POST['precio'] : 0;

        if ($tienda_id > 0 && $producto_id > 0) {
            TiendaModel::upsertItem($tienda_id, $producto_id, $precio);
        }

        header("Location: index.php?r=compras/tiendas/items&id=$tienda_id");
        exit;
    }

    public function borrar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        TiendaModel::delete($id);
        header("Location: index.php?r=compras/tiendas");
        exit;
    }

    public function borrarItem() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $tienda_id = isset($_GET['tienda_id']) ? (int)$_GET['tienda_id'] : 0;

        TiendaModel::deleteItem($id);
        header("Location: index.php?r=compras/tiendas/items&id=$tienda_id");
        exit;
    }
}
