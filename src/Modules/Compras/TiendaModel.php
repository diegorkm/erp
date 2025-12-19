<?php

require_once __DIR__ . '/../../Core/Model.php';

class TiendaModel extends Model {

    public static function all() {
        return self::db()->query("SELECT * FROM tiendas ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $stmt = self::db()->prepare("SELECT * FROM tiendas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($nombre) {
        $stmt = self::db()->prepare("INSERT INTO tiendas (nombre) VALUES (?)");
        $stmt->execute([$nombre]);
    }

    public static function update($id, $nombre) {
        $stmt = self::db()->prepare("UPDATE tiendas SET nombre = ? WHERE id = ?");
        $stmt->execute([$nombre, $id]);
    }

    public static function delete($id) {
        self::db()->prepare("DELETE FROM tienda_items WHERE tienda_id = ?")->execute([$id]);
        self::db()->prepare("DELETE FROM tiendas WHERE id = ?")->execute([$id]);
    }

    // Lista items del proveedor con nombre de producto + precio
    public static function getItems($tienda_id) {
        $stmt = self::db()->prepare("
            SELECT ti.id, ti.tienda_id, ti.producto_id, ti.precio,
                   p.nombre AS producto
            FROM tienda_items ti
            JOIN productos p ON p.id = ti.producto_id
            WHERE ti.tienda_id = ?
            ORDER BY p.nombre
        ");
        $stmt->execute([$tienda_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Inserta o actualiza precio del proveedor para un producto
    public static function upsertItem($tienda_id, $producto_id, $precio) {
        $stmt = self::db()->prepare("
            INSERT INTO tienda_items (tienda_id, producto_id, precio)
            VALUES (?, ?, ?)
            ON CONFLICT(tienda_id, producto_id)
            DO UPDATE SET precio = excluded.precio
        ");
        $stmt->execute([$tienda_id, $producto_id, $precio]);
    }

    public static function deleteItem($id) {
        $stmt = self::db()->prepare("DELETE FROM tienda_items WHERE id = ?");
        $stmt->execute([$id]);
    }
}
