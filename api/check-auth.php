<?php
// api/check-auth.php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'loggedIn' => true,
        'userId' => $_SESSION['user_id'],
        'userName' => $_SESSION['user_name'],
        'userEmail' => $_SESSION['user_email'],
        'isAdmin' => ($_SESSION['role'] ?? 'user') === 'admin'
    ]);
} else {
    echo json_encode(['loggedIn' => false]);
}
?>