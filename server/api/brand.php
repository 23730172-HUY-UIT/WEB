<?php
header('Content-Type: application/json');
require_once '../php_action/db_connect.php';

$id = $_GET['id'] ?? null;

// Lấy danh sách brand hoặc 1 brand
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($id) {
        $sql = "SELECT * FROM brands WHERE brand_id = ?";
        $stmt = $connect->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($brand = $result->fetch_assoc()) {
            echo json_encode($brand);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Brand not found']);
        }
    } else {
        $sql = "SELECT * FROM brands";
        $result = $connect->query($sql);
        $brands = [];
        while ($row = $result->fetch_assoc()) {
            $brands[] = $row;
        }
        echo json_encode($brands);
    }
    exit;
}

// Tạo brand mới
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $brand_status = $data['brand_status'] ?? 1;
    // Không có brand_name trong bảng
    $sql = "INSERT INTO brands (brand_status) VALUES (?)";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param('i', $brand_status);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'brand_id' => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Insert failed']);
    }
    exit;
}

// Sửa brand
if ($_SERVER['REQUEST_METHOD'] === 'PUT' && $id) {
    $data = json_decode(file_get_contents('php://input'), true);
    $brand_status = $data['brand_status'] ?? 1;
    $sql = "UPDATE brands SET brand_status = ? WHERE brand_id = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param('ii', $brand_status, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
    exit;
}

// Xóa brand
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $id) {
    $sql = "DELETE FROM brands WHERE brand_id = ?";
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