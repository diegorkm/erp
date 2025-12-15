<?php

require_once __DIR__ . '/../../Core/Controller.php';
require_once __DIR__ . '/GastoModel.php';
require_once __DIR__ . '/../Obras/ObraModel.php';

class GastoModel extends Model
{
    protected $table = 'gastos';

    public function getAll()
    {
        return $this->db()->query("
            SELECT g.*, o.nombre AS obra
            FROM gastos g
            LEFT JOIN obras o ON g.obra_id = o.id
            ORDER BY g.fecha DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db()->prepare("SELECT * FROM gastos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->db()->prepare("
            INSERT INTO gastos (descripcion, monto, fecha, categoria, obra_id)
            VALUES (?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $data['descripcion'],
            $data['monto'],
            $data['fecha'],
            $data['categoria'] ?? null,
            $data['obra_id']
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db()->prepare("
            UPDATE gastos
            SET descripcion=?, monto=?, fecha=?, categoria=?
            WHERE id=?
        ");

        $stmt->execute([
            $data['descripcion'],
            $data['monto'],
            $data['fecha'],
            $data['categoria'] ?? null,
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db()->prepare("DELETE FROM gastos WHERE id=?");
        $stmt->execute([$id]);
    }
}
