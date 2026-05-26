<?php
session_start();
include 'includes/db.php';

$status = $_GET['status'] ?? null;
$paymentId = $_GET['payment_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pagamento recusado | Dona Pimenta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-[#F9FAFB] pb-24 lg:pb-8">
<?php include 'includes/header.php'; ?>
<main class="max-w-3xl mx-auto px-4 py-10">
  <div class="bg-white rounded-3xl shadow-lg p-8 text-center">
    <h1 class="text-3xl font-bold text-red-600 mb-4">Pagamento não aprovado</h1>
    <p class="text-gray-700 mb-6">O pagamento não foi concluído. Verifique seus dados ou tente novamente.</p>
    <?php if ($paymentId): ?>
      <p class="mb-4"><strong>ID do pagamento:</strong> <?php echo htmlspecialchars($paymentId); ?></p>
    <?php endif; ?>
    <a href="checkout.php" class="inline-block bg-pimenta-red text-white px-6 py-3 rounded-full font-semibold hover:bg-[#B22222] transition-colors">Voltar ao checkout</a>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
