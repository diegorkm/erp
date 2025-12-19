<?php

require_once __DIR__ . '/../../Core/Model.php';

class ObraMaterialModel extends Model {

    public static function materialesByObra($obra_id) {
        $stmt = self::db()->prepare("
            SELECT om.*, p.nombre AS producto
            FROM obra_materiales om
            JOIN productos p ON p.id = om.producto_id
            WHERE om.obra_id = ?
            ORDER BY om.id DESC
        ");
        $stmt->execute([$obra_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addMaterial($obra_id, $producto_id, $cantidad, $fecha) {
        $stmt = self::db()->prepare("
            INSERT INTO obra_materiales (obra_id, producto_id, cantidad, fecha)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$obra_id, $producto_id, $cantidad, $fecha]);
    }

    public static function listarProductos() {
        return self::db()->query("SELECT * FROM productos ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
    }
}
