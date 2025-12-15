<?php
require_once __DIR__ . '/TrabajadorModel.php';
require_once __DIR__ . '/../../Core/Controller.php';

class TrabajadorController extends Controller {

    public function listar() {
        $trabajadores = TrabajadorModel::all();
        $this->view('rrhh/trabajadores_listar', compact('trabajadores'));
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            TrabajadorModel::create($_POST['nombre'], $_POST['rut'], $_POST['cargo']);
            header("Location: index.php?r=rrhh/trabajadores");
            exit;
        }
        $this->view('rrhh/trabajadores_crear');
    }

    public function editar() {
        $id = $_GET['id'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            TrabajadorModel::update($id, $_POST['nombre'], $_POST['rut'], $_POST['cargo']);
            header("Location: index.php?r=rrhh/trabajadores");
            exit;
        }

        $trabajador = TrabajadorModel::find($id);
        $this->view('rrhh/trabajadores_editar', compact('trabajador'));
    }

    public function borrar() {
        $id = $_GET['id'] ?? null;
        TrabajadorModel::delete($id);
        header("Location: index.php?r=rrhh/trabajadores");
    }

}
