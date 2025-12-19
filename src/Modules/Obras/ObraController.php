<?php

require_once __DIR__ . '/../../Core/Controller.php';
require_once __DIR__ . '/ObraModel.php';
require_once __DIR__ . '/ObraMaterialModel.php';
require_once __DIR__ . '/../Productos/ProductoModel.php';

class ObraController extends Controller {

    public function index() {
        $obras = ObraModel::all();
        $this->view('obras/obras_listar', compact('obras'));
    }

    public function form() {
        $obra = null;
        if (isset($_GET['id'])) {
            $obra = ObraModel::find((int)$_GET['id']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                "nombre" => $_POST["nombre"] ?? "",
                "ubicacion" => $_POST["ubicacion"] ?? "",
                "fecha_inicio" => $_POST["fecha_inicio"] ?? null,
                "fecha_fin" => $_POST["fecha_fin"] ?? null,
                "estado" => $_POST["estado"] ?? "En ejecución",
            ];

            if ($obra && isset($obra["id"])) {
                ObraModel::update((int)$obra["id"], $data);
            } else {
                ObraModel::create($data);
            }

            header("Location: index.php?r=obras");
            exit;
        }

        $this->view('obras/obras_form', compact('obra'));
    }

    public function detalle() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $obra = ObraModel::find($id);
        if (!$obra) {
            header("Location: index.php?r=obras");
            exit;
        }

        $materiales = ObraMaterialModel::materialesByObra($id);
        $productos = ProductoModel::all();

        $this->view('obras/obras_detalle', compact('obra', 'materiales', 'productos'));
    }

    public function addMaterial() {
        $obra_id = isset($_POST['obra_id']) ? (int)$_POST['obra_id'] : 0;
        $producto_id = isset($_POST['producto_id']) ? (int)$_POST['producto_id'] : 0;
        $cantidad = isset($_POST['cantidad']) ? (float)$_POST['cantidad'] : 0;
        $fecha = $_POST['fecha'] ?? date('Y-m-d');

        if ($obra_id > 0 && $producto_id > 0 && $cantidad > 0) {
            ObraMaterialModel::addMaterial($obra_id, $producto_id, $cantidad, $fecha);
        }

        header("Location: index.php?r=obras/detalle&id=$obra_id");
        exit;
    }

    public function materiales() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        $obra = ObraModel::find($id);
        if (!$obra) {
            header("Location: index.php?r=obras");
            exit;
        }

        $materiales = ObraMaterialModel::materialesByObra($id);

        $this->view('obras/obras_materiales', compact('obra', 'materiales'));
    }

    public function borrar() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            ObraModel::delete($id);
        }
        header("Location: index.php?r=obras");
        exit;
    }
}
