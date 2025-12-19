<?php

class Database {
    private static $instance = null;

    public static function get() {
        if (!self::$instance) {
            $config = include __DIR__ . '/../../config/config.php';
            $path = $config['db_path'];

            self::$instance = new PDO("sqlite:$path");
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            self::$instance->exec("PRAGMA foreign_keys = ON;");
            self::$instance->exec("PRAGMA busy_timeout = 5000;");
        }
        return self::$instance;
    }
}
