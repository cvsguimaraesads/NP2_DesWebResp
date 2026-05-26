<?php
require_once __DIR__ . '/includes/db.php';
$email = 'admin@donapimenta.com';
$stmt = $conn->prepare('SELECT senha, is_admin FROM usuarios WHERE email = ? LIMIT 1');
if (!$stmt) {
    echo 'PREPARE_ERROR:' . $conn->error . "\n";
    exit;
}
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    echo 'NOT_FOUND\n';
    exit;
}
$stmt->bind_result($senha, $is_admin);
$stmt->fetch();
echo 'HASH:' . $senha . "\n";
echo 'IS_ADMIN:' . $is_admin . "\n";
echo password_verify('admin123', $senha) ? "VERIFY_OK\n" : "VERIFY_FAIL\n";
