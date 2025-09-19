<?php
header('Content-Type: application/json');
require_once '../php_action/db_connect.php';

$id = $_GET['id'] ?? null;

// Lấy danh sách category hoặc 1 category
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($id) {
        $sql = "SELECT * FROM categories WHERE categories_id = ?";
        $stmt = $connect->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($category = $result->fetch_assoc()) {
            echo json_encode($category);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Category not found']);
        }
    } else {
        $sql = "SELECT * FROM categories";
        $result = $connect->query($sql);
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
        echo json_encode($categories);
    }
    exit;
}

// Tạo category mới
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $categories_name = $data['categories_name'] ?? '';
    $categories_status = $data['categories_status'] ?? 1;
    if (!$categories_name) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing categories_name']);
        exit;
    }
    $sql = "INSERT INTO categories (categories_name, categories_status) VALUES (?, ?)";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param('si', $categories_name, $categories_status);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'categories_id' => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Insert failed']);
    }
    exit;
}

// Sửa category
if ($_SERVER['REQUEST_METHOD'] === 'PUT' && $id) {
    $data = json_decode(file_get_contents('php://input'), true);
    $categories_name = $data['categories_name'] ?? '';
    $categories_status = $data['categories_status'] ?? 1;
    $sql = "UPDATE categories SET categories_name = ?, categories_status = ? WHERE categories_id = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param('sii', $categories_name, $categories_status, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
    exit;
}

// Xóa category
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $id) {
    $sql = "DELETE FROM categories WHERE categories_id = ?";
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