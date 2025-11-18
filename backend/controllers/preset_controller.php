<?php


require_once __DIR__ . '/../services/preset_service.php';
require_once __DIR__ . '/../utils/response.php';

function handle_get_all_presets() {
    $presets = service_get_all_presets();
    send_success($presets, 'Presets retrieved successfully');
}

function handle_get_preset($id) {
    $result = service_get_preset($id);

    if (isset($result['error'])) {
        $status = isset($result['status']) ? $result['status'] : 400;
        send_error($result['error'], $status);
    }

    send_success($result['data'], 'Preset retrieved successfully');
}

function handle_create_preset($data) {
    $result = service_create_preset($data);

    if (isset($result['error'])) {
        $status = isset($result['status']) ? $result['status'] : 400;
        send_error($result['error'], $status);
    }

    $message = isset($result['message']) ? $result['message'] : 'Preset created successfully';
    send_success($result['data'], $message);
}

function handle_update_preset($id, $data) {
    $result = service_update_preset($id, $data);

    if (isset($result['error'])) {
        $status = isset($result['status']) ? $result['status'] : 400;
        send_error($result['error'], $status);
    }

    $message = isset($result['message']) ? $result['message'] : 'Preset updated successfully';
    send_success($result['data'], $message);
}

function handle_delete_preset($id) {
    $result = service_delete_preset($id);

    if (isset($result['error'])) {
        $status = isset($result['status']) ? $result['status'] : 400;
        send_error($result['error'], $status);
    }

    $message = isset($result['message']) ? $result['message'] : 'Preset deleted successfully';
    send_success($result['data'], $message);
}
?>
