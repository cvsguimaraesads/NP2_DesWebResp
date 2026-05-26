<?php
session_start();
include 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    $stmt = $conn->prepare('SELECT id, nome, senha FROM usuarios WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $nome, $senha_hash);
        $stmt->fetch();
        if (password_verify($senha, $senha_hash)) {
            $_SESSION['usuario_id'] = $id;
            $_SESSION['usuario_nome'] = $nome;
            $redirect = isset($_POST['redirect']) ? trim($_POST['redirect']) : 'index.php';
            $allowedRedirects = ['index.php', 'checkout.php'];
            if (!in_array($redirect, $allowedRedirects, true)) {
                $redirect = 'index.php';
            }
            header('Location: ' . $redirect);
            exit;
        } else {
            echo '<script>alert("Senha incorreta!"); window.location="login.php";</script>';
        }
    } else {
        echo '<script>alert("Usuário não encontrado!"); window.location="login.php";</script>';
    }
    $stmt->close();
}
?>

