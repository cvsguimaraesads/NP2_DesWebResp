<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'sexshop';

$info = [
    'host' => $host,
    'user' => $user,
    'pass' => $pass === '' ? '(empty)' : '(set)',
    'db' => $db,
];

echo '<pre>' . print_r($info, true) . '</pre>';

$conn = @new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo '<pre>Connection error: ' . htmlspecialchars($conn->connect_error) . '</pre>';
    exit;
}

echo '<pre>Connected successfully. Server info: ' . htmlspecialchars($conn->server_info) . '</pre>';

$result = $conn->query("SHOW TABLES LIKE 'usuarios'");
if ($result) {
    echo '<pre>usuarios table exists: ' . ($result->num_rows > 0 ? 'yes' : 'no') . '</pre>';
} else {
    echo '<pre>SHOW TABLES error: ' . htmlspecialchars($conn->error) . '</pre>';
}

$stmt = $conn->prepare('SELECT id, nome, email, senha, is_admin FROM usuarios WHERE email = ? LIMIT 1');
if ($stmt) {
    $email = 'admin@donapimenta.com';
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    echo '<pre>Admin found: ' . $stmt->num_rows . '</pre>';
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $nome, $email, $senha, $is_admin);
        $stmt->fetch();
        echo '<pre>' . print_r([
            'id' => $id,
            'nome' => $nome,
            'email' => $email,
            'senha' => $senha,
            'is_admin' => $is_admin,
            'verify_admin123' => password_verify('admin123', $senha) ? 'OK' : 'FAIL',
        ], true) . '</pre>';
    }
    $stmt->close();
} else {
    echo '<pre>Prepare error: ' . htmlspecialchars($conn->error) . '</pre>';
}

$conn->close();
