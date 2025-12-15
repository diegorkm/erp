<?php

require_once __DIR__ . '/../../Core/Controller.php';
require_once __DIR__ . '/GastoModel.php';
require_once __DIR__ . '/../Obras/ObraModel.php';

class FinanzasController extends Controller
{
    public function listar()
    {
        $model = new GastoModel();
        $gastos = $model->getAll();

        $this->view('finanzas/finanzas_listar', compact('gastos'));
    }

    public function crear()
    {
        $obras = ObraModel::all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new GastoModel();
            $model->create($_POST);

            header('Location: index.php?r=finanzas');
            exit;
        }

        $this->view('finanzas/finanzas_crear', compact('obras'));
    }

    public function editar()
    {
        require_once __DIR__ . '/../Obras/ObraModel.php';

        $model = new GastoModel();
        $gasto = $model->getById($_GET['id']);

        // cargar obras
        $obras = ObraModel::all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model->update($_GET['id'], $_POST);
            header('Location: index.php?r=finanzas');
            exit;
        }

        $this->view('finanzas/finanzas_editar', compact('gasto', 'obras'));
    }


    public function borrar()
    {
        $model = new GastoModel();
        $model->delete($_GET['id']);

        header('Location: index.php?r=finanzas');
        exit;
    }
}
