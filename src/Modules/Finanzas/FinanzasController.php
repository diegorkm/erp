<?php

require_once __DIR__ . '/../../Core/Controller.php';
require_once __DIR__ . '/GastoModel.php';
require_once __DIR__ . '/../Obras/ObraModel.php';

class FinanzasController extends Controller
{
    public function listar()
    {
        $gastos = GastoModel::all();
        $this->view('finanzas/finanzas_listar', compact('gastos'));
    }

    public function crear()
    {
        $obras = ObraModel::all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Filtrar solo columnas existentes en la tabla gastos
            $data = [
                'descripcion' => $_POST['descripcion'] ?? '',
                'monto'       => isset($_POST['monto']) ? (float)$_POST['monto'] : 0,
                'fecha'       => $_POST['fecha'] ?? date('Y-m-d'),
                'obra_id'     => (isset($_POST['obra_id']) && $_POST['obra_id'] !== '') ? (int)$_POST['obra_id'] : null,
            ];

            GastoModel::create($data);

            header('Location: index.php?r=finanzas');
            exit;
        }

        $this->view('finanzas/finanzas_crear', compact('obras'));
    }

    public function editar()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $gasto = GastoModel::find($id);

        if (!$gasto) {
            header('Location: index.php?r=finanzas');
            exit;
        }

        $obras = ObraModel::all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'descripcion' => $_POST['descripcion'] ?? '',
                'monto'       => isset($_POST['monto']) ? (float)$_POST['monto'] : 0,
                'fecha'       => $_POST['fecha'] ?? date('Y-m-d'),
                'obra_id'     => (isset($_POST['obra_id']) && $_POST['obra_id'] !== '') ? (int)$_POST['obra_id'] : null,
            ];

            GastoModel::update($id, $data);

            header('Location: index.php?r=finanzas');
            exit;
        }

        $this->view('finanzas/finanzas_editar', compact('gasto', 'obras'));
    }

    public function borrar()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            GastoModel::delete($id);
        }

        header('Location: index.php?r=finanzas');
        exit;
    }
}
