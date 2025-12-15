<?php

require_once __DIR__ . '/../../Core/Model.php';
require_once __DIR__ . '/../../Core/Database.php';

class TrabajadorModel extends Model {

    public static function all() {
        $stmt = self::db()->query("SELECT * FROM trabajadores");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($nombre, $rut, $cargo) {
        $stmt = self::db()->prepare("INSERT INTO trabajadores (nombre, rut, cargo) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $rut, $cargo]);
    }

    public static function find($id) {
        $stmt = self::db()->prepare("SELECT * FROM trabajadores WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($id, $nombre, $rut, $cargo) {
        $stmt = self::db()->prepare("
            UPDATE trabajadores 
            SET nombre = ?, rut = ?, cargo = ?
            WHERE id = ?
        ");
        $stmt->execute([$nombre, $rut, $cargo, $id]);
    }

    public static function delete($id) {
        $stmt = self::db()->prepare("DELETE FROM trabajadores WHERE id = ?");
        $stmt->execute([$id]);
    }

}
