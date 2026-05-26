<?php
require_once __DIR__ . '/includes/db.php';
$email = 'admin@donapimenta.com';
$stmt = $conn->prepare('SELECT id, nome, senha, is_admin FROM usuarios WHERE email = ? LIMIT 1');
$result = [];
if (!$stmt) {
    $result[] = 'PREPARE_ERROR:' . $conn->error;
} else {
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    $result[] = 'FOUND:' . $stmt->num_rows;
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $nome, $senha, $is_admin);
        $stmt->fetch();
        $result[] = 'ID:' . $id;
        $result[] = 'NAME:' . $nome;
        $result[] = 'HASH:' . $senha;
        $result[] = 'IS_ADMIN:' . $is_admin;
        $result[] = 'VERIFY:' . (password_verify('admin123', $senha) ? 'OK' : 'FAIL');
    }
    $stmt->close();
}
file_put_contents(__DIR__ . '/debug_admin_login.txt', implode("\n", $result));
