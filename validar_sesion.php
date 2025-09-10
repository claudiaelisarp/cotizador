<?php
session_status() === PHP_SESSION_ACTIVE ?: session_start();

header('Content-Type: application/json');

if (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id'])) {
    echo json_encode(['estado' => 'ok']);
} else {
    echo json_encode([
        'estado' => 'error',
        'texto' => 'Sesión expirada. Por favor, vuelve a iniciar sesión.'
    ]);
}
