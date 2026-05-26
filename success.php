<?php
session_start();
include 'includes/db.php';

$paymentId = $_GET['payment_id'] ?? null;
$status = $_GET['status'] ?? null;
$orderId = intval($_GET['external_reference'] ?? 0);

if ($orderId > 0 && $status === 'approved') {
    $stmt = $conn->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
    if ($stmt) {
        $statusText = 'Pago';
        $stmt->bind_param('si', $statusText, $orderId);
        $stmt->execute();
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pagamento aprovado | Dona Pimenta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-[#F9FAFB] pb-24 lg:pb-8">
<?php include 'includes/header.php'; ?>
<main class="max-w-3xl mx-auto px-4 py-10">
  <div class="bg-white rounded-3xl shadow-lg p-8 text-center">
    <h1 class="text-3xl font-bold text-pimenta-red mb-4">Pagamento aprovado!</h1>
    <p class="text-gray-700 mb-6">Obrigado! Seu pedido foi confirmado com sucesso.</p>
    <?php if ($orderId > 0): ?>
      <p class="mb-2"><strong>Pedido:</strong> #<?php echo $orderId; ?></p>
    <?php endif; ?>
    <?php if ($paymentId): ?>
      <p class="mb-4"><strong>ID do pagamento:</strong> <?php echo htmlspecialchars($paymentId); ?></p>
    <?php endif; ?>
    <a href="index.php" class="inline-block bg-pimenta-red text-white px-6 py-3 rounded-full font-semibold hover:bg-[#B22222] transition-colors">Voltar para a loja</a>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
