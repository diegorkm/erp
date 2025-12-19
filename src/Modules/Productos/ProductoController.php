<?php

require_once __DIR__ . '/../../Core/Controller.php';
require_once __DIR__ . '/ProductoModel.php';

class ProductoController extends Controller {

    public function index() {
        $productos = ProductoModel::all();
        $this->view('productos/productos_listar', compact('productos'));
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $precio = $_POST['precio'] ?? 0;
            $stock  = $_POST['stock'] ?? 0;
            $descripcion = $_POST['descripcion'] ?? null;

            ProductoModel::create($nombre, $precio, $stock, $descripcion);
            header("Location: index.php?r=productos");
            exit;
        }

        $this->view('productos/productos_crear');
    }

    public function editar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $producto = ProductoModel::find($id);
        if (!$producto) {
            header("Location: index.php?r=productos");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $precio = $_POST['precio'] ?? 0;
            $stock  = $_POST['stock'] ?? 0;
            $descripcion = $_POST['descripcion'] ?? null;

            ProductoModel::update($id, $nombre, $precio, $stock, $descripcion);
            header("Location: index.php?r=productos");
            exit;
        }

        $this->view('productos/productos_editar', compact('producto'));
    }

    public function borrar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            ProductoModel::delete($id);
        }
        header("Location: index.php?r=productos");
        exit;
    }
}
