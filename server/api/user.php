<?php
header('Content-Type: application/json');
require_once '../php_action/db_connect.php';

$id = $_GET['id'] ?? null;

// Lấy danh sách user hoặc 1 user
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($id) {
        $sql = "SELECT user_id, username, email FROM users WHERE user_id = ?";
        $stmt = $connect->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($user = $result->fetch_assoc()) {
            echo json_encode($user);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'User not found']);
        }
    } else {
        $sql = "SELECT user_id, username, email FROM users";
        $result = $connect->query($sql);
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode($users);
    }
    exit;
}

// Tạo user mới
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    $email = $data['email'] ?? '';
    if (!$username || !$password || !$email) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing fields']);
        exit;
    }
    $password_md5 = md5($password);
    $sql = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param('sss', $username, $password_md5, $email);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'user_id' => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Insert failed']);
    }
    exit;
}

// Sửa user
if ($_SERVER['REQUEST_METHOD'] === 'PUT' && $id) {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'] ?? '';
    $email = $data['email'] ?? '';
    $sql = "UPDATE users SET username = ?, email = ? WHERE user_id = ?";
    $stmt = $connect->prepare($sql);
    $stmt->bind_param('ssi', $username, $email, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
    exit;
}

// Xóa user
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $id) {
    $sql = "DELETE FROM users WHERE user_id = ?";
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