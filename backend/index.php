<?php


error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

require_once __DIR__ . '/controllers/device_controller.php';
require_once __DIR__ . '/controllers/preset_controller.php';
require_once __DIR__ . '/utils/response.php';

try {
    $request_method = $_SERVER['REQUEST_METHOD'];


    $resource = isset($_GET['resource']) ? $_GET['resource'] : '';
    $id = isset($_GET['id']) ? $_GET['id'] : null;

    if (empty($resource) && isset($_SERVER['PATH_INFO'])) {
        $path = trim($_SERVER['PATH_INFO'], '/');
        $segments = explode('/', $path);
        $resource = $segments[0] ?? '';
        $id = $segments[1] ?? null;
    }

    if (empty($resource)) {
        send_success([
            'message' => 'Device Simulator API',
            'version' => '1.0.0',
            'usage' => 'Use index.php?resource=devices or index.php?resource=presets',
            'examples' => [
                'GET all devices' => 'index.php?resource=devices',
                'GET device by ID' => 'index.php?resource=devices&id=1',
                'POST device' => 'index.php?resource=devices (with JSON body)',
                'PUT device' => 'index.php?resource=devices&id=1 (with JSON body)',
                'DELETE device' => 'index.php?resource=devices&id=1',
            ],
            'endpoints' => [
                'GET index.php?resource=devices' => 'Get all devices',
                'GET index.php?resource=devices&id={id}' => 'Get single device',
                'POST index.php?resource=devices' => 'Create device',
                'PUT index.php?resource=devices&id={id}' => 'Update device',
                'DELETE index.php?resource=devices&id={id}' => 'Delete device',
                'GET index.php?resource=presets' => 'Get all presets',
                'GET index.php?resource=presets&id={id}' => 'Get single preset',
                'POST index.php?resource=presets' => 'Create preset',
                'PUT index.php?resource=presets&id={id}' => 'Update preset',
                'DELETE index.php?resource=presets&id={id}' => 'Delete preset',
            ]
        ], 'API is running');
    }

    $request_body = json_decode(file_get_contents('php://input'), true);

    if ($request_method !== 'GET' && $request_body === null && file_get_contents('php://input') !== '') {
        send_error('Invalid JSON in request body', 400);
    }

    if ($resource === 'devices') {
        if ($request_method === 'GET') {
            if ($id !== null) {
                handle_get_device($id);
            } else {
                handle_get_all_devices();
            }
        } else if ($request_method === 'POST') {
            if ($id !== null) {
                send_error('ID should not be provided when creating', 400);
            }
            handle_create_device($request_body ?? []);
        } else if ($request_method === 'PUT') {
            if ($id === null) {
                send_error('ID is required for update', 400);
            }
            handle_update_device($id, $request_body ?? []);
        } else if ($request_method === 'DELETE') {
            if ($id === null) {
                send_error('ID is required for delete', 400);
            }
            handle_delete_device($id);
        } else {
            send_error('Method not allowed', 405);
        }
    } else if ($resource === 'presets') {
        if ($request_method === 'GET') {
            if ($id !== null) {
                handle_get_preset($id);
            } else {
                handle_get_all_presets();
            }
        } else if ($request_method === 'POST') {
            if ($id !== null) {
                send_error('ID should not be provided when creating', 400);
            }
            handle_create_preset($request_body ?? []);
        } else if ($request_method === 'PUT') {
            if ($id === null) {
                send_error('ID is required for update', 400);
            }
            handle_update_preset($id, $request_body ?? []);
        } else if ($request_method === 'DELETE') {
            if ($id === null) {
                send_error('ID is required for delete', 400);
            }
            handle_delete_preset($id);
        } else {
            send_error('Method not allowed', 405);
        }
    } else {
        send_error('Resource not found. Available: devices, presets', 404);
    }

} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    send_error('An unexpected error occurred', 500);
}
?>
