<?php


function send_json($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');

    echo json_encode($data);
    exit;
}

function send_success($data = null, $message = 'Success') {
    send_json([
        'success' => true,
        'message' => $message,
        'data' => $data
    ], 200);
}

function send_error($message, $status = 400) {
    send_json([
        'success' => false,
        'error' => $message,
        'data' => null
    ], $status);
}
?>
