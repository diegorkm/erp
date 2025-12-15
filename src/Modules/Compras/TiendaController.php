<?php

require_once __DIR__ . '/TiendaModel.php';
require_once __DIR__ . '/../../Core/Controller.php';

class TiendaController extends Controller {

    public function index() {
        $tiendas = TiendaModel::all();
        $this->view('compras/tiendas_listar', compact('tiendas'));
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            TiendaModel::create($_POST['nombre']);
            header("Location: index.php?r=compras/tiendas");
            exit;
        }
        $this->view('compras/tiendas_crear');
    }

    public function editar() {
        $id = $_GET['id'];
        $tienda = TiendaModel::find($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            TiendaModel::update($id, $_POST['nombre']);
            header("Location: index.php?r=compras/tiendas");
            exit;
        }

        $this->view('compras/tiendas_editar', compact('tienda'));
    }

    public function items() {
        $id = $_GET['id'];
        $tienda = TiendaModel::find($id);
        $items = TiendaModel::getItems($id);

        $this->view('compras/tiendas_items', compact('tienda', 'items'));
    }

    public function addItem() {
        TiendaModel::addItem($_POST['tienda_id'], $_POST['item']);
        header("Location: index.php?r=compras/tiendas/items&id={$_POST['tienda_id']}");
    }

    public function borrar() {
        TiendaModel::delete($_GET['id']);
        header("Location: index.php?r=compras/tiendas");
    }

    public function borrarItem() {
        $id = $_GET['id'];
        $tienda_id = $_GET['tienda_id'];
        TiendaModel::deleteItem($id);
        header("Location: index.php?r=compras/tiendas/items&id=$tienda_id");
    }
}
