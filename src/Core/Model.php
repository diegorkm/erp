<?php
require_once __DIR__ . '/Database.php';

abstract class Model {
    protected static function db() {
        return Database::get();
    }
}
