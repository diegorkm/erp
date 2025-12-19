<?php

require_once __DIR__ . '/../../Core/Model.php';

class TrabajadorModel extends Model {

    public static function all() {
        return self::db()->query("SELECT * FROM trabajadores ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $stmt = self::db()->prepare("SELECT * FROM trabajadores WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $stmt = self::db()->prepare("
            INSERT INTO trabajadores (nombre, rut, cargo, telefono, direccion, sueldo, activo)
            VALUES (:nombre, :rut, :cargo, :telefono, :direccion, :sueldo, :activo)
        ");
        $stmt->execute([
            ':nombre'    => $data['nombre'] ?? '',
            ':rut'       => $data['rut'] ?? null,
            ':cargo'     => $data['cargo'] ?? null,
            ':telefono'  => $data['telefono'] ?? null,
            ':direccion' => $data['direccion'] ?? null,
            ':sueldo'    => isset($data['sueldo']) ? (float)$data['sueldo'] : 0,
            ':activo'    => isset($data['activo']) ? (int)$data['activo'] : 1,
        ]);
    }

    public static function update($id, $data) {
        $stmt = self::db()->prepare("
            UPDATE trabajadores
            SET nombre = :nombre,
                rut = :rut,
                cargo = :cargo,
                telefono = :telefono,
                direccion = :direccion,
                sueldo = :sueldo,
                activo = :activo
            WHERE id = :id
        ");
        $stmt->execute([
            ':nombre'    => $data['nombre'] ?? '',
            ':rut'       => $data['rut'] ?? null,
            ':cargo'     => $data['cargo'] ?? null,
            ':telefono'  => $data['telefono'] ?? null,
            ':direccion' => $data['direccion'] ?? null,
            ':sueldo'    => isset($data['sueldo']) ? (float)$data['sueldo'] : 0,
            ':activo'    => isset($data['activo']) ? (int)$data['activo'] : 1,
            ':id'        => (int)$id,
        ]);
    }

    public static function delete($id) {
        $stmt = self::db()->prepare("DELETE FROM trabajadores WHERE id = ?");
        $stmt->execute([(int)$id]);
    }
}
