<?php


require_once __DIR__ . '/../models/preset_model.php';
require_once __DIR__ . '/../utils/validator.php';

function service_get_all_presets() {
    return get_all_presets();
}

function service_get_preset($id) {
    if (!is_numeric($id) || $id <= 0) {
        return ['error' => 'Invalid preset ID'];
    }

    $preset = get_preset_by_id($id);

    if (!$preset) {
        return ['error' => 'Preset not found', 'status' => 404];
    }

    return ['data' => $preset];
}

function service_create_preset($data) {
    $missing = validate_required($data, ['name', 'devices']);
    if (!empty($missing)) {
        return ['error' => 'Missing required fields: ' . implode(', ', $missing)];
    }

    if (!is_array($data['devices']) || empty($data['devices'])) {
        return ['error' => 'Devices must be a non-empty array'];
    }

    if (preset_name_exists($data['name'])) {
        return ['error' => 'A preset with this name already exists', 'status' => 409];
    }

    foreach ($data['devices'] as $device) {
        if (!isset($device['type']) || !isset($device['settings'])) {
            return ['error' => 'Each device must have type and settings'];
        }

        if (!validate_device_type($device['type'])) {
            return ['error' => 'Invalid device type in preset'];
        }
    }

    $name = sanitize_string($data['name']);
    $description = isset($data['description']) ? sanitize_string($data['description']) : '';
    $devices = $data['devices'];

    $id = create_preset($name, $description, $devices);

    if (!$id) {
        return ['error' => 'Failed to create preset', 'status' => 500];
    }

    $preset = get_preset_by_id($id);
    return ['data' => $preset, 'message' => 'Preset created successfully'];
}

function service_update_preset($id, $data) {
    if (!is_numeric($id) || $id <= 0) {
        return ['error' => 'Invalid preset ID'];
    }

    $existing = get_preset_by_id($id);
    if (!$existing) {
        return ['error' => 'Preset not found', 'status' => 404];
    }

    $missing = validate_required($data, ['name', 'devices']);
    if (!empty($missing)) {
        return ['error' => 'Missing required fields: ' . implode(', ', $missing)];
    }

    if (!is_array($data['devices']) || empty($data['devices'])) {
        return ['error' => 'Devices must be a non-empty array'];
    }

    if ($data['name'] !== $existing['name']) {
        if (preset_name_exists($data['name'], $id)) {
            return ['error' => 'A preset with this name already exists', 'status' => 409];
        }
    }

    foreach ($data['devices'] as $device) {
        if (!isset($device['type']) || !isset($device['settings'])) {
            return ['error' => 'Each device must have type and settings'];
        }

        if (!validate_device_type($device['type'])) {
            return ['error' => 'Invalid device type in preset'];
        }
    }

    $name = sanitize_string($data['name']);
    $description = isset($data['description']) ? sanitize_string($data['description']) : '';
    $devices = $data['devices'];

    $result = update_preset($id, $name, $description, $devices);

    if (!$result) {
        return ['error' => 'Failed to update preset', 'status' => 500];
    }

    $updated = get_preset_by_id($id);
    return ['data' => $updated, 'message' => 'Preset updated successfully'];
}

function service_delete_preset($id) {
    if (!is_numeric($id) || $id <= 0) {
        return ['error' => 'Invalid preset ID'];
    }

    $preset = get_preset_by_id($id);
    if (!$preset) {
        return ['error' => 'Preset not found', 'status' => 404];
    }

    $result = delete_preset($id);

    if (!$result) {
        return ['error' => 'Failed to delete preset', 'status' => 500];
    }

    return ['data' => null, 'message' => 'Preset deleted successfully'];
}
?>
