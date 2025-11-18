<?php


function validate_required($data, $fields) {
    $missing = [];
    foreach ($fields as $field) {
        if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
            $missing[] = $field;
        }
    }
    return $missing;
}

function validate_device_type($type) {
    return in_array($type, ['light', 'fan']);
}

function validate_light_settings($settings) {
    if (!is_array($settings)) return false;

    return isset($settings['power']) &&
           isset($settings['brightness']) &&
           isset($settings['temperature']) &&
           is_bool($settings['power']) &&
           is_numeric($settings['brightness']) &&
           in_array($settings['temperature'], ['warm', 'neutral', 'cool', 'pink']);
}

function validate_fan_settings($settings) {
    if (!is_array($settings)) return false;

    return isset($settings['power']) &&
           isset($settings['speed']) &&
           is_bool($settings['power']) &&
           is_numeric($settings['speed']);
}

function sanitize_string($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}
?>
