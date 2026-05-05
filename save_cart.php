<?php
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['cart'])) {
    $_SESSION['cart'] = $data['cart'];
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>