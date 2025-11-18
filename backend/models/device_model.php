<?php

require_once __DIR__ . '/../config/database.php';

function get_all_devices() {
    $conn = get_db_connection();
    if (!$conn) return [];

    try {
        $query = "SELECT id, type, name, position_x, position_y, settings,
                  created_at, updated_at FROM devices ORDER BY created_at DESC";

        $stmt = $conn->prepare($query);
        $stmt->execute();
        $devices = $stmt->fetchAll();

        foreach ($devices as &$device) {
            $device['settings'] = json_decode($device['settings'], true);
            $device['id'] = (int)$device['id'];
            $device['position_x'] = (int)$device['position_x'];
            $device['position_y'] = (int)$device['position_y'];
        }

        return $devices;
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return [];
    }
}

function get_device_by_id($id) {
    $conn = get_db_connection();
    if (!$conn) return false;

    try {
        $query = "SELECT id, type, name, position_x, position_y, settings,
                  created_at, updated_at FROM devices WHERE id = :id";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $device = $stmt->fetch();

        if ($device) {
            $device['settings'] = json_decode($device['settings'], true);
            $device['id'] = (int)$device['id'];
            $device['position_x'] = (int)$device['position_x'];
            $device['position_y'] = (int)$device['position_y'];
        }

        return $device;
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    }
}

function create_device($type, $name, $position_x, $position_y, $settings) {
    $conn = get_db_connection();
    if (!$conn) return false;

    try {
        $query = "INSERT INTO devices (type, name, position_x, position_y, settings)
                  VALUES (:type, :name, :position_x, :position_y, :settings)";

        $settings_json = json_encode($settings);

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':position_x', $position_x, PDO::PARAM_INT);
        $stmt->bindParam(':position_y', $position_y, PDO::PARAM_INT);
        $stmt->bindParam(':settings', $settings_json);

        if ($stmt->execute()) {
            return $conn->lastInsertId();
        }

        return false;
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    }
}

function update_device($id, $settings, $position_x, $position_y) {
    $conn = get_db_connection();
    if (!$conn) return false;

    try {
        $query = "UPDATE devices
                  SET settings = :settings,
                      position_x = :position_x,
                      position_y = :position_y,
                      updated_at = CURRENT_TIMESTAMP
                  WHERE id = :id";

        $settings_json = json_encode($settings);

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':settings', $settings_json);
        $stmt->bindParam(':position_x', $position_x, PDO::PARAM_INT);
        $stmt->bindParam(':position_y', $position_y, PDO::PARAM_INT);

        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    }
}

function delete_device($id) {
    $conn = get_db_connection();
    if (!$conn) return false;

    try {
        $query = "DELETE FROM devices WHERE id = :id";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    }
}
?>
