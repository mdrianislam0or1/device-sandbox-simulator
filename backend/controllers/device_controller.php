<?php


require_once __DIR__ . '/../services/device_service.php';
require_once __DIR__ . '/../utils/response.php';

function handle_get_all_devices() {
    $devices = service_get_all_devices();
    send_success($devices, 'Devices retrieved successfully');
}

function handle_get_device($id) {
    $result = service_get_device($id);

    if (isset($result['error'])) {
        $status = isset($result['status']) ? $result['status'] : 400;
        send_error($result['error'], $status);
    }

    send_success($result['data'], 'Device retrieved successfully');
}

function handle_create_device($data) {
    $result = service_create_device($data);

    if (isset($result['error'])) {
        $status = isset($result['status']) ? $result['status'] : 400;
        send_error($result['error'], $status);
    }

    $message = isset($result['message']) ? $result['message'] : 'Device created successfully';
    send_success($result['data'], $message);
}

function handle_update_device($id, $data) {
    $result = service_update_device($id, $data);

    if (isset($result['error'])) {
        $status = isset($result['status']) ? $result['status'] : 400;
        send_error($result['error'], $status);
    }

    $message = isset($result['message']) ? $result['message'] : 'Device updated successfully';
    send_success($result['data'], $message);
}

function handle_delete_device($id) {
    $result = service_delete_device($id);

    if (isset($result['error'])) {
        $status = isset($result['status']) ? $result['status'] : 400;
        send_error($result['error'], $status);
    }

    $message = isset($result['message']) ? $result['message'] : 'Device deleted successfully';
    send_success($result['data'], $message);
}
?>
