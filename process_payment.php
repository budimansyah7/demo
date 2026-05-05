<?php
session_start();
require_once 'koneksi.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['cart']) || empty($data['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

// Generate invoice number
$no_invoice = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);

// Insert transaksi
$total = $data['total'];
$payment = $data['payment'];
$change = $data['change'];

$query = "INSERT INTO transaksi (no_invoice, total_bayar, uang_dibayar, uang_kembali) 
          VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "siii", $no_invoice, $total, $payment, $change);

if (mysqli_stmt_execute($stmt)) {
    $transaksi_id = mysqli_insert_id($conn);
    
    // Insert detail transaksi
    $query_detail = "INSERT INTO detail_transaksi (transaksi_id, menu_id, qty, subtotal) VALUES (?, ?, ?, ?)";
    $stmt_detail = mysqli_prepare($conn, $query_detail);
    
    foreach ($data['cart'] as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        mysqli_stmt_bind_param($stmt_detail, "iiii", $transaksi_id, $item['id'], $item['quantity'], $subtotal);
        mysqli_stmt_execute($stmt_detail);
    }
    
    // Clear cart session
    $_SESSION['cart'] = [];
    
    echo json_encode([
        'success' => true,
        'invoice' => $no_invoice,
        'message' => 'Pembayaran berhasil'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan transaksi']);
}

mysqli_close($conn);
?>