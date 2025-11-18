<?php


require_once __DIR__ . '/../config/database.php';

function get_all_presets() {
    $conn = get_db_connection();
    if (!$conn) return [];

    try {
        $query = "SELECT id, name, description, devices,
                  created_at, updated_at FROM presets ORDER BY created_at DESC";

        $stmt = $conn->prepare($query);
        $stmt->execute();
        $presets = $stmt->fetchAll();

        foreach ($presets as &$preset) {
            $preset['devices'] = json_decode($preset['devices'], true);
            $preset['id'] = (int)$preset['id'];
        }

        return $presets;
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return [];
    }
}

function get_preset_by_id($id) {
    $conn = get_db_connection();
    if (!$conn) return false;

    try {
        $query = "SELECT id, name, description, devices,
                  created_at, updated_at FROM presets WHERE id = :id";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $preset = $stmt->fetch();

        if ($preset) {
            $preset['devices'] = json_decode($preset['devices'], true);
            $preset['id'] = (int)$preset['id'];
        }

        return $preset;
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    }
}

function create_preset($name, $description, $devices) {
    $conn = get_db_connection();
    if (!$conn) return false;

    try {
        $query = "INSERT INTO presets (name, description, devices)
                  VALUES (:name, :description, :devices)";

        $devices_json = json_encode($devices);

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':devices', $devices_json);

        if ($stmt->execute()) {
            return $conn->lastInsertId();
        }

        return false;
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    }
}

function update_preset($id, $name, $description, $devices) {
    $conn = get_db_connection();
    if (!$conn) return false;

    try {
        $query = "UPDATE presets
                  SET name = :name,
                      description = :description,
                      devices = :devices,
                      updated_at = CURRENT_TIMESTAMP
                  WHERE id = :id";

        $devices_json = json_encode($devices);

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':devices', $devices_json);

        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    }
}

function delete_preset($id) {
    $conn = get_db_connection();
    if (!$conn) return false;

    try {
        $query = "DELETE FROM presets WHERE id = :id";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    }
}

function preset_name_exists($name, $exclude_id = null) {
    $conn = get_db_connection();
    if (!$conn) return false;

    try {
        $query = "SELECT COUNT(*) as count FROM presets WHERE name = :name";

        if ($exclude_id) {
            $query .= " AND id != :id";
        }

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':name', $name);

        if ($exclude_id) {
            $stmt->bindParam(':id', $exclude_id, PDO::PARAM_INT);
        }

        $stmt->execute();
        $result = $stmt->fetch();

        return $result['count'] > 0;
    } catch (PDOException $e) {
        error_log("Error: " . $e->getMessage());
        return false;
    }
}
?>
