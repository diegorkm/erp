<?php

require_once __DIR__ . '/../../Core/Model.php';

class GastoModel extends Model {

    public static function all() {
        return self::db()->query("
            SELECT g.*, o.nombre AS obra
            FROM gastos g
            LEFT JOIN obras o ON o.id = g.obra_id
            ORDER BY g.id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($data) {
        $stmt = self::db()->prepare("
            INSERT INTO gastos (descripcion, monto, fecha, obra_id)
            VALUES (:descripcion, :monto, :fecha, :obra_id)
        ");
        $stmt->execute([
            ':descripcion' => $data['descripcion'] ?? '',
            ':monto'       => $data['monto'] ?? 0,
            ':fecha'       => $data['fecha'] ?? date('Y-m-d'),
            ':obra_id'     => !empty($data['obra_id']) ? (int)$data['obra_id'] : null,
        ]);
    }

    public static function find($id) {
        $stmt = self::db()->prepare("SELECT * FROM gastos WHERE id = ?");
        $stmt->execute([(int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($id, $data) {
        $stmt = self::db()->prepare("
            UPDATE gastos
            SET descripcion = :descripcion,
                monto = :monto,
                fecha = :fecha,
                obra_id = :obra_id
            WHERE id = :id
        ");
        $stmt->execute([
            ':descripcion' => $data['descripcion'] ?? '',
            ':monto'       => $data['monto'] ?? 0,
            ':fecha'       => $data['fecha'] ?? date('Y-m-d'),
            ':obra_id'     => !empty($data['obra_id']) ? (int)$data['obra_id'] : null,
            ':id'          => (int)$id,
        ]);
    }

    public static function delete($id) {
        $stmt = self::db()->prepare("DELETE FROM gastos WHERE id = ?");
        $stmt->execute([(int)$id]);
    }
}
