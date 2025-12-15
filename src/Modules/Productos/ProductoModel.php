<?php

require_once __DIR__ . '/../../Core/Model.php';

class ProductoModel extends Model {

    public static function all() {
        $stmt = self::db()->query("SELECT * FROM productos ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $stmt = self::db()->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($nombre, $precio, $stock, $descripcion, $tienda_id) {
        $stmt = self::db()->prepare("
            INSERT INTO productos (nombre, precio, stock, descripcion, tienda_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$nombre, $precio, $stock, $descripcion, $tienda_id]);
    }

    public static function update($id, $nombre, $precio, $stock, $descripcion, $tienda_id) {
        $stmt = self::db()->prepare("
            UPDATE productos
            SET nombre = ?, precio = ?, stock = ?, descripcion = ?, tienda_id = ?
            WHERE id = ?
        ");
        $stmt->execute([$nombre, $precio, $stock, $descripcion, $tienda_id, $id]);
    }

    public static function delete($id) {
        $stmt = self::db()->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->execute([$id]);
    }
}
