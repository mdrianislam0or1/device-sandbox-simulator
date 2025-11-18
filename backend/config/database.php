<?php


function get_db_connection() {
    $host = "localhost";
    $db_name = "device_simulator";
    $username = "root";
    $password = "";

    try {
        $conn = new PDO(
            "mysql:host=$host;dbname=$db_name;charset=utf8mb4",
            $username,
            $password
        );

        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $conn;
    } catch(PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        return null;
    }
}
?>
