<?php


require_once __DIR__ . '/../models/device_model.php';
require_once __DIR__ . '/../utils/validator.php';

function service_get_all_devices() {
    return get_all_devices();
}

function service_get_device($id) {
    if (!is_numeric($id) || $id <= 0) {
        return ['error' => 'Invalid device ID'];
    }

    $device = get_device_by_id($id);

    if (!$device) {
        return ['error' => 'Device not found', 'status' => 404];
    }

    return ['data' => $device];
}

function service_create_device($data) {
    $missing = validate_required($data, ['type', 'name', 'settings']);
    if (!empty($missing)) {
        return ['error' => 'Missing required fields: ' . implode(', ', $missing)];
    }

    if (!validate_device_type($data['type'])) {
        return ['error' => 'Invalid device type. Must be "light" or "fan"'];
    }

    if ($data['type'] === 'light') {
        if (!validate_light_settings($data['settings'])) {
            return ['error' => 'Invalid light settings'];
        }
    } else if ($data['type'] === 'fan') {
        if (!validate_fan_settings($data['settings'])) {
            return ['error' => 'Invalid fan settings'];
        }
    }

    $type = sanitize_string($data['type']);
    $name = sanitize_string($data['name']);
    $position_x = isset($data['position_x']) ? (int)$data['position_x'] : 0;
    $position_y = isset($data['position_y']) ? (int)$data['position_y'] : 0;
    $settings = $data['settings'];

    $id = create_device($type, $name, $position_x, $position_y, $settings);

    if (!$id) {
        return ['error' => 'Failed to create device', 'status' => 500];
    }

    return [
        'data' => [
            'id' => (int)$id,
            'type' => $type,
            'name' => $name,
            'position_x' => $position_x,
            'position_y' => $position_y,
            'settings' => $settings
        ],
        'message' => 'Device created successfully'
    ];
}

function service_update_device($id, $data) {
    if (!is_numeric($id) || $id <= 0) {
        return ['error' => 'Invalid device ID'];
    }

    $existing = get_device_by_id($id);
    if (!$existing) {
        return ['error' => 'Device not found', 'status' => 404];
    }

    if (isset($data['settings'])) {
        if ($existing['type'] === 'light') {
            if (!validate_light_settings($data['settings'])) {
                return ['error' => 'Invalid light settings'];
            }
        } else if ($existing['type'] === 'fan') {
            if (!validate_fan_settings($data['settings'])) {
                return ['error' => 'Invalid fan settings'];
            }
        }
    }

    $settings = isset($data['settings']) ? $data['settings'] : $existing['settings'];
    $position_x = isset($data['position_x']) ? (int)$data['position_x'] : $existing['position_x'];
    $position_y = isset($data['position_y']) ? (int)$data['position_y'] : $existing['position_y'];

    $result = update_device($id, $settings, $position_x, $position_y);

    if (!$result) {
        return ['error' => 'Failed to update device', 'status' => 500];
    }

    $updated = get_device_by_id($id);
    return ['data' => $updated, 'message' => 'Device updated successfully'];
}

function service_delete_device($id) {
    if (!is_numeric($id) || $id <= 0) {
        return ['error' => 'Invalid device ID'];
    }

    $device = get_device_by_id($id);
    if (!$device) {
        return ['error' => 'Device not found', 'status' => 404];
    }

    $result = delete_device($id);

    if (!$result) {
        return ['error' => 'Failed to delete device', 'status' => 500];
    }

    return ['data' => null, 'message' => 'Device deleted successfully'];
}
?>
