<?php

function base_url($path = '')
{
    if (defined('BASE_URL')) {
        return BASE_URL . ltrim($path, '/');
    }
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    return $protocol . $host . $base . '/' . ltrim($path, '/');
}

function base_path($path = '') {
    return realpath(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . ltrim($path, '/'));
}

function views_path($path = '') {
    return base_path('app' . DIRECTORY_SEPARATOR . 'views'. DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR));
}

function render($view, $data = [], $layout = 'layout') {
    extract($data);
    ob_start();
    require_once views_path($view . ".php");
    $content = ob_get_clean();
    require_once views_path($layout . ".php");
}

function redirect($path = '', $queryParams = []) {
    $url = base_url(ltrim($path, '/'));
    if (!empty($queryParams)) {
        $url .= '?' . http_build_query($queryParams);
    }
    header('Location: ' . $url);
    exit();
}

function config($key) {
    $config = require base_path('config/config.php');
    $keys = explode('.', $key);
    $value = $config;
    foreach ($keys as $key) {
        if (!isset($config[$key])) {
            throw new Exception("Config key '$key' not found");
        }
        $value = $config[$key];
    }
    return $value;
}

function sanitize($value) {
    return htmlspecialchars(strip_tags($value));
}

function getFullName() {
    if (isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
        return $_SESSION['first_name'] . ' ' . $_SESSION['last_name'];
    } else {
        return $_SESSION['username'];
    }
}

function setSessionMessage($type, $message) {
    $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    $_SESSION['message_type'] = $type;
    $_SESSION['message_text'] = $message;
}

function route($name, $params = []) {
    return Router::route($name, $params);
}