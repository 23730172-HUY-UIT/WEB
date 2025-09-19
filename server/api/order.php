<?php
header('Content-Type: application/json');
require_once '../php_action/db_connect.php';

$id = $_GET['id'] ?? null;

// Lấy danh sách order hoặc 1 order
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($id) {
        $sql = "SELECT * FROM orders WHERE order_id = ?";
        $stmt = $connect->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($order = $result->fetch_assoc()) {
            echo json_encode($order);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Order not found']);
        }
    } else {
        $sql = "SELECT * FROM orders";
        $result = $connect->query($sql);
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        echo json_encode($orders);
    }
    exit;
}

// Tạo order mới
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $order_date = $data['order_date'] ?? '';
    $client_name = $data['client_name'] ?? '';
    $client_contact = $data['client_contact'] ?? '';
    $sub_total = $data['sub_total'] ?? 0;
    $vat = $data['vat'] ?? 0;
    $total_amount = $data['total_amount'] ?? 0;
    $discount = $data['discount'] ?? 0;
    $grand_total = $data['grand_total'] ?? 0;
    $paid = $data['paid'] ?? 0;
    $due = $data['due'] ?? 0;
    $payment_type = $data['payment_type'] ?? '';
    $payment_status = $data['payment_status'] ?? '';
    $order_status = $data['order_status'] ?? 1;

    if (!$order_date || !$client_name) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }

    $sql = "INSERT INTO orders (order_date, client_name, client_contact, sub_total, vat, total_amount, discount, grand_total, paid, due, payment_type, payment_status, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param('sssdddddddssi', $order_date, $client_name, $client_contact, $sub_total, $vat, $total_amount, $discount, $grand_total, $paid, $due, $payment_type, $payment_status, $order_status);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'order_id' => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Insert failed']);
    }
    exit;
}

// Sửa order
if ($_SERVER['REQUEST_METHOD'] === 'PUT' && $id) {
    $data = json_decode(file_get_contents('php://input'), true);
    $order_date = $data['order_date'] ?? '';
    $client_name = $data['client_name'] ?? '';
    $client_contact = $data['client_contact'] ?? '';
    $sub_total = $data['sub_total'] ?? 0;
    $vat = $data['vat'] ?? 0;
    $total_amount = $data['total_amount'] ?? 0;
    $discount = $data['discount'] ?? 0;
    $grand_total = $data['grand_total'] ?? 0;
    $paid = $data['paid'] ?? 0;
    $due = $data['due'] ?? 0;
    $payment_type = $data['payment_type'] ?? '';
    $payment_status = $data['payment_status'] ?? '';
    $order_status = $data['order_status'] ?? 1;

    $sql = "UPDATE orders SET order_date=?, client_name=?, client_contact=?, sub_total=?, vat=?, total_amount=?, discount=?, grand_total=?, paid=?, due=?, payment_type=?, payment_status=?, order_status=? WHERE order_id=?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param('sssdddddddssii', $order_date, $client_name, $client_contact, $sub_total, $vat, $total_amount, $discount, $grand_total, $paid, $due, $payment_type, $payment_status, $order_status, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
    exit;
}

// Xóa order
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $id) {
    $sql = "DELETE FROM orders WHERE order_id = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Delete failed']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed']);