<?php

require_once __DIR__ . '/ObraModel.php';
require_once __DIR__ . '/ObraMaterialModel.php';
require_once __DIR__ . '/../../Core/Controller.php';

class ObraController extends Controller {

    // MOSTRAR LISTA
    public function index() {
        $obras = ObraModel::all();
        $this->view("obras/obras_listar", compact("obras"));
    }

    // CREAR / EDITAR EN UNA SOLA VISTA
    public function form() {
        $id = $_GET["id"] ?? null;

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $data = [
                "nombre" => $_POST["nombre"],
                "direccion" => $_POST["direccion"],
                "cliente" => $_POST["cliente"],
                "comuna" => $_POST["comuna"],
                "fecha_inicio" => $_POST["fecha_inicio"],
                "fecha_fin" => $_POST["fecha_fin"],
                "estado" => $_POST["estado"]
            ];

            if ($id) {
                ObraModel::update($id, $data);
            } else {
                ObraModel::create($data);
            }

            header("Location: index.php?r=obras");
            exit;
        }

        $obra = $id ? ObraModel::find($id) : null;
        $this->view("obras/obras_form", compact("obra"));
    }

    // DETALLE (MATERIALES, COSTOS, ETC)
    public function detalle() {
        $id = $_GET["id"];
        $obra = ObraModel::find($id);
        $materiales = ObraMaterialModel::materialesByObra($id);
        $productos = ObraMaterialModel::listarProductos();

        $this->view("obras/obras_detalle", compact("obra", "materiales", "productos"));
    }

    // AGREGAR MATERIAL A LA OBRA
    public function addMaterial() {
        $data = [
            "obra_id" => $_POST["obra_id"],
            "producto_id" => $_POST["producto_id"],
            "cantidad" => $_POST["cantidad"],
            "costo" => $_POST["costo"],
            "fecha" => $_POST["fecha"],
            "observaciones" => $_POST["observaciones"]
        ];

        ObraMaterialModel::addMaterial($data);

        header("Location: index.php?r=obras/detalle&id=" . $_POST["obra_id"]);
    }

    public function borrar() {
        ObraModel::delete($_GET["id"]);
        header("Location: index.php?r=obras");
    }
}
