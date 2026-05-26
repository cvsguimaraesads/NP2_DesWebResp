<?php
include 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // Verifica se o e-mail já está cadastrado
    $check = $conn->prepare('SELECT id FROM usuarios WHERE email = ?');
    $check->bind_param('s', $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo '<script>alert("E-mail já cadastrado!"); window.location="cadastro.php";</script>';
        exit;
    }
    $check->close();

    // Insere novo usuário
    $stmt = $conn->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $nome, $email, $senha);
    if ($stmt->execute()) {
        echo '<script>alert("Cadastro realizado com sucesso!"); window.location="login.php";</script>';
    } else {
        echo '<script>alert("Erro ao cadastrar. Tente novamente."); window.location="cadastro.php";</script>';
    }
    $stmt->close();
}
?>

