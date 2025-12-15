<?php

require_once __DIR__ . '/../../Core/Model.php';
require_once __DIR__ . '/../../Core/Database.php';

class TiendaModel extends Model {

    public static function all() {
        return self::db()->query("
            SELECT * FROM tiendas ORDER BY id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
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

    public static function getItems($tienda_id) {
        $stmt = self::db()->prepare("SELECT * FROM tienda_items WHERE tienda_id = ?");
        $stmt->execute([$tienda_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addItem($tienda_id, $item) {
        $stmt = self::db()->prepare("INSERT INTO tienda_items (tienda_id, item) VALUES (?, ?)");
        $stmt->execute([$tienda_id, $item]);
    }

    public static function deleteItem($id) {
        $stmt = self::db()->prepare("DELETE FROM tienda_items WHERE id = ?");
        $stmt->execute([$id]);
    }
}
