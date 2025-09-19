<?php
header('Content-Type: application/json');
require_once '../php_action/db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Username and password required']);
    exit;
}

$password_md5 = md5($password);
$sql = "SELECT * FROM users WHERE username = ? AND password = ?";
$stmt = $connect->prepare($sql);
$stmt->bind_param('ss', $username, $password_md5);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    session_start();
    $user = $result->fetch_assoc();
    $_SESSION['userId'] = $user['user_id'];
    echo json_encode(['success' => true, 'userId' => $user['user_id']]);
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
}