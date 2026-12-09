<?php
session_start();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
            http_response_code(403);
            exit('Jeton CSRF invalide.');
        }
    }
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: /job-portal/login.php');
        exit;
    }
}

function require_role($role) {
    require_login();
    if ($_SESSION['user']['role'] !== $role) {
        http_response_code(403);
        exit('Accès refusé.');
    }
}

function flash($name = null, $value = null) {
    if ($name === null) return $_SESSION['flash'] ?? [];
    if ($value === null) {
        $message = $_SESSION['flash'][$name] ?? null;
        unset($_SESSION['flash'][$name]);
        return $message;
    }
    $_SESSION['flash'][$name] = $value;
}

function redirect($path) {
    header('Location: ' . $path);
    exit;
}
