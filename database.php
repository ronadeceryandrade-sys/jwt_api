<?php
function getDB() {
    $host = "localhost";
    $db   = "jwt_auth_db";
    $user = "root";
    $pass = "";

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die(json_encode(["error" => "DB Connection failed: " . $e->getMessage()]));
    }
}