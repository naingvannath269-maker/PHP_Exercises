<?php
    $dbcon = "mysql:host=localhost;dbname=db_test";

    try {
        $pdo = new PDO($dbcon, "root", "");
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
?>