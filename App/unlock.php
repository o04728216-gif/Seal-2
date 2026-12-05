<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

function gateResponse($status, $body) {
    http_response_code($status);
    echo json_encode($body);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    gateResponse(405, ['success' => false, 'error' => 'method_not_allowed']);
}

$postedToken = $_POST['gate_token'] ?? '';
$sessionToken = $_SESSION['gate_token'] ?? '';
if (!is_string($postedToken) || !is_string($sessionToken) || $sessionToken === '' || !hash_equals($sessionToken, $postedToken)) {
    gateResponse(403, ['success' => false, 'error' => 'invalid_token']);
}

$action = $_POST['action'] ?? '';
if ($action === 'start_swipe') {
    $_SESSION['gate_swipe_started_at'] = microtime(true);
    gateResponse(200, ['success' => true]);
}

if ($action === 'cancel_swipe') {
    unset($_SESSION['gate_swipe_started_at']);
    gateResponse(200, ['success' => true]);
}

if ($action === 'complete_swipe') {
    $swipeStartedAt = $_SESSION['gate_swipe_started_at'] ?? null;
    unset($_SESSION['gate_swipe_started_at']);
    $swipeDuration = is_numeric($swipeStartedAt) ? microtime(true) - (float)$swipeStartedAt : 0;
    $elapsedMs = filter_var($_POST['elapsed_ms'] ?? null, FILTER_VALIDATE_INT);
    if ($elapsedMs === false || $elapsedMs < 350 || $swipeDuration < 0.3 || $swipeDuration > 30 || abs(($elapsedMs / 1000) - $swipeDuration) > 2.5) {
        gateResponse(403, ['success' => false, 'error' => 'swipe_not_verified']);
    }
    $_SESSION['gate_swipe_verified'] = true;
    gateResponse(200, ['success' => true]);
}

if ($action === 'start_hold') {
    $_SESSION['gate_hold_started_at'] = microtime(true);
    gateResponse(200, ['success' => true]);
}

if ($action === 'cancel_hold') {
    unset($_SESSION['gate_hold_started_at']);
    gateResponse(200, ['success' => true]);
}

if ($action !== 'unlock_gate') {
    gateResponse(400, ['success' => false, 'error' => 'invalid_action']);
}

$swipeVerified = ($_SESSION['gate_swipe_verified'] ?? false) === true;
$startedAt = $_SESSION['gate_hold_started_at'] ?? null;
unset($_SESSION['gate_hold_started_at'], $_SESSION['gate_swipe_verified']);
$holdDuration = is_numeric($startedAt) ? microtime(true) - (float)$startedAt : 0;
if (!$swipeVerified && ($holdDuration < 2.75 || $holdDuration > 30)) {
    gateResponse(403, ['success' => false, 'error' => 'hold_not_verified']);
}

session_regenerate_id(true);
$_SESSION['gate_unlocked'] = true;
$_SESSION['gate_unlock_version'] = 1;
$_SESSION['unlocked_at'] = time();
gateResponse(200, ['success' => true, 'redirect' => 'invitation.php']);
