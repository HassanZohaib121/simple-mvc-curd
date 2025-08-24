<?php
class Post {
    private static function connect() {
        $config = require "config.php";
        return new PDO(
            "mysql:host=".$config['db_host'].";dbname=".$config['db_name'],
            $config['db_user'],
            $config['db_pass']
        );
    }

    public static function all() {
        $stmt = self::connect()->query("SELECT * FROM posts ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $stmt = self::connect()->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
