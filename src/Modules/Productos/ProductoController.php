<?php

require_once __DIR__ . '/../../Core/Controller.php';
require_once __DIR__ . '/ProductoModel.php';
require_once __DIR__ . '/../Compras/TiendaModel.php';

class ProductoController extends Controller {

    public function index() {
        $productos = ProductoModel::all();
        $this->view('productos/productos_listar', compact('productos'));
    }

    public function crear() {
        $tiendas = TiendaModel::all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ProductoModel::create($_POST['nombre'], $_POST['precio'], $_POST['stock'], $_POST['descripcion'], $_POST['tienda_id']);
            header("Location: index.php?r=productos");
            exit;
        }

        $this->view('productos/productos_crear', compact('tiendas'));
    }

    public function editar() {
        $id = $_GET['id'];
        $producto = ProductoModel::find($id);
        $tiendas = TiendaModel::all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ProductoModel::update($id, $_POST['nombre'], $_POST['precio'], $_POST['stock'], $_POST['descripcion'], $_POST['tienda_id']);
            header("Location: index.php?r=productos");
            exit;
        }

        $this->view('productos/productos_editar', compact('producto', 'tiendas'));
    }

    public function borrar() {
        $id = $_GET['id'];
        ProductoModel::delete($id);
        header("Location: index.php?r=productos");
    }
}
