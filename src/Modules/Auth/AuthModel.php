<?php

require_once __DIR__ . '/../../Core/Model.php';
require_once __DIR__ . '/../../Core/Database.php';

class AuthModel extends Model {

    public static function findByUsername($username) {
        $stmt = self::db()->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
