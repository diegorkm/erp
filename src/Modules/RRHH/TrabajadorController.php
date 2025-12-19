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

            $data = [
                'nombre'    => $_POST['nombre'] ?? '',
                'rut'       => $_POST['rut'] ?? null,
                'cargo'     => $_POST['cargo'] ?? null,
                'telefono'  => $_POST['telefono'] ?? null,
                'direccion' => $_POST['direccion'] ?? null,
                'sueldo'    => isset($_POST['sueldo']) ? (float)$_POST['sueldo'] : 0,
                'activo'    => isset($_POST['activo']) ? (int)$_POST['activo'] : 1,
            ];

            TrabajadorModel::create($data);

            header("Location: index.php?r=rrhh/trabajadores");
            exit;
        }

        $this->view('rrhh/trabajadores_crear');
    }

    public function editar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header("Location: index.php?r=rrhh/trabajadores");
            exit;
        }

        $trabajador = TrabajadorModel::find($id);
        if (!$trabajador) {
            header("Location: index.php?r=rrhh/trabajadores");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'nombre'    => $_POST['nombre'] ?? '',
                'rut'       => $_POST['rut'] ?? null,
                'cargo'     => $_POST['cargo'] ?? null,
                'telefono'  => $_POST['telefono'] ?? null,
                'direccion' => $_POST['direccion'] ?? null,
                'sueldo'    => isset($_POST['sueldo']) ? (float)$_POST['sueldo'] : 0,
                'activo'    => isset($_POST['activo']) ? (int)$_POST['activo'] : 1,
            ];

            TrabajadorModel::update($id, $data);

            header("Location: index.php?r=rrhh/trabajadores");
            exit;
        }

        $this->view('rrhh/trabajadores_editar', compact('trabajador'));
    }

    public function borrar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            TrabajadorModel::delete($id);
        }
        header("Location: index.php?r=rrhh/trabajadores");
        exit;
    }
}
