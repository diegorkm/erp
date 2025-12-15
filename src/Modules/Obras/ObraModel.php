<?php

require_once __DIR__ . '/../../Core/Model.php';

class ObraModel extends Model {

    public static function all() {
        return self::db()->query("SELECT * FROM obras ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $stmt = self::db()->prepare("SELECT * FROM obras WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $stmt = self::db()->prepare("
            INSERT INTO obras (nombre, direccion, cliente, comuna, fecha_inicio, fecha_fin, estado)
            VALUES (:nombre, :direccion, :cliente, :comuna, :fecha_inicio, :fecha_fin, :estado)
        ");
        $stmt->execute($data);
    }

    public static function update($id, $data) {
        $data["id"] = $id;
        $stmt = self::db()->prepare("
            UPDATE obras SET
                nombre = :nombre,
                direccion = :direccion,
                cliente = :cliente,
                comuna = :comuna,
                fecha_inicio = :fecha_inicio,
                fecha_fin = :fecha_fin,
                estado = :estado
            WHERE id = :id
        ");
        $stmt->execute($data);
    }

    public static function delete($id) {
        $stmt = self::db()->prepare("DELETE FROM obras WHERE id=?");
        $stmt->execute([$id]);
    }
}
