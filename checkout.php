<?php
session_start();
include 'includes/db.php';
include 'includes/mercadopago.php';
if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php?redirect=checkout.php');
    exit;
}
$cart = $_SESSION['carrinho'] ?? [];
$produtos = [];
$total = 0;
if (!empty($cart)) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $sql = "SELECT * FROM produtos WHERE id IN ($ids)";
    $res = $conn->query($sql);
    while ($p = $res->fetch_assoc()) {
        $p['quantidade'] = $cart[$p['id']];
        $p['subtotal'] = $p['quantidade'] * $p['preco'];
        $total += $p['subtotal'];
        $produtos[] = $p;
    }
}
$userEmail = '';
$stmtUser = $conn->prepare('SELECT email FROM usuarios WHERE id = ? LIMIT 1');
if ($stmtUser) {
    $stmtUser->bind_param('i', $_SESSION['usuario_id']);
    $stmtUser->execute();
    $stmtUser->bind_result($userEmail);
    $stmtUser->fetch();
    $stmtUser->close();
}
$errors = [];
$success = false;
$orderId = null;
$pixPaymentReady = false;
$pixPaymentData = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $cep = trim($_POST['cep'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $paymentMethod = trim($_POST['payment_method'] ?? 'card');
    $cardToken = trim($_POST['mp_card_token'] ?? '');
    $paymentMethodId = trim($_POST['mp_payment_method_id'] ?? '');
    if (!in_array($paymentMethod, ['card', 'pix'], true)) {
        $paymentMethod = 'card';
    }
    if ($paymentMethod === 'card' && !$cardToken) {
        $errors[] = 'Erro ao processar o cartão. Atualize a página e tente novamente.';
    }
    if (!$nome) $errors[] = 'Informe o nome completo.';
    if (!$endereco) $errors[] = 'Informe o endere�o de entrega.';
    if (!$cep) $errors[] = 'Informe o CEP.';
    if (!$telefone) $errors[] = 'Informe o telefone.';
    if (empty($produtos)) $errors[] = 'Seu carrinho est� vazio.';
    if (empty($errors)) {
        $status = 'Pendente';
        $stmt = $conn->prepare('INSERT INTO pedidos (usuario_id, total, status) VALUES (?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('ids', $_SESSION['usuario_id'], $total, $status);
            if ($stmt->execute()) {
                $orderId = $stmt->insert_id;
                $stmt->close();
                $itemStmt = $conn->prepare('INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, preco_unitario) VALUES (?, ?, ?, ?)');
                foreach ($produtos as $item) {
                    $itemStmt->bind_param('iiid', $orderId, $item['id'], $item['quantidade'], $item['preco']);
                    $itemStmt->execute();
                }
                $itemStmt->close();

                $payer = [
                    'email' => $userEmail ?: 'cliente@donapimenta.com',
                    'name' => $nome,
                    'phone' => [
                        'area_code' => preg_replace('/\D/', '', substr($telefone, 0, 2)),
                        'number' => preg_replace('/\D/', '', substr($telefone, 2)),
                    ],
                    'address' => [
                        'street_name' => $endereco,
                        'zip_code' => preg_replace('/\D/', '', $cep),
                    ],
                ];

                $mpItems = [];
                foreach ($produtos as $item) {
                    $mpItems[] = [
                        'title' => $item['nome'],
                        'quantity' => intval($item['quantidade']),
                        'unit_price' => floatval($item['preco']),
                        'currency_id' => 'BRL',
                    ];
                }

                if ($paymentMethod === 'card') {
                    $paymentResult = mp_process_card_payment($cardToken, $payer, $total, $orderId, $paymentMethodId);
                    if (!empty($paymentResult['error'])) {
                        $errors[] = 'Erro ao processar pagamento: ' . htmlspecialchars($paymentResult['message']);
                        $stmtUpdate = $conn->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
                        if ($stmtUpdate) {
                            $failedStatus = 'Falha';
                            $stmtUpdate->bind_param('si', $failedStatus, $orderId);
                            $stmtUpdate->execute();
                            $stmtUpdate->close();
                        }
                    } elseif (strtolower($paymentResult['status'] ?? '') === 'approved') {
                        $stmtUpdate = $conn->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
                        if ($stmtUpdate) {
                            $paidStatus = 'Pago';
                            $stmtUpdate->bind_param('si', $paidStatus, $orderId);
                            $stmtUpdate->execute();
                            $stmtUpdate->close();
                        }
                        $_SESSION['carrinho'] = [];
                        $success = true;
                    } else {
                        $errors[] = 'Pagamento não aprovado: ' . htmlspecialchars($paymentResult['response']['status_detail'] ?? 'Tente novamente.');
                        $stmtUpdate = $conn->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
                        if ($stmtUpdate) {
                            $failedStatus = 'Falha';
                            $stmtUpdate->bind_param('si', $failedStatus, $orderId);
                            $stmtUpdate->execute();
                            $stmtUpdate->close();
                        }
                    }
                } elseif ($paymentMethod === 'pix') {
                    $paymentResult = mp_process_pix_payment($orderId, $payer, $total);
                    if (!empty($paymentResult['error'])) {
                        $errors[] = 'Erro ao gerar PIX: ' . htmlspecialchars($paymentResult['message']);
                        $stmtUpdate = $conn->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
                        if ($stmtUpdate) {
                            $failedStatus = 'Falha';
                            $stmtUpdate->bind_param('si', $failedStatus, $orderId);
                            $stmtUpdate->execute();
                            $stmtUpdate->close();
                        }
                    } else {
                        $pixData = $paymentResult['response']['point_of_interaction']['transaction_data'] ?? null;
                    if (!empty($pixData['qr_code_base64']) || !empty($pixData['qr_code'])) {
                        $_SESSION['carrinho'] = [];
                        $pixPaymentReady = true;
                        $pixPaymentData = $pixData;
                    } else {
                        $errors[] = 'Não foi possível gerar o QR Code PIX. Tente novamente.';
                        $stmtUpdate = $conn->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
                        if ($stmtUpdate) {
                            $failedStatus = 'Falha';
                            $stmtUpdate->bind_param('si', $failedStatus, $orderId);
                            $stmtUpdate->execute();
                            $stmtUpdate->close();
                        }
                    }
                    }
                } else {
                    $preference = mp_create_preference($mpItems, $payer, $orderId, $paymentMethod);
                    if (!empty($preference['error'])) {
                        $errors[] = 'Erro ao conectar com Mercado Pago: ' . htmlspecialchars($preference['message']);
                    } else {
                        $preferenceId = $preference['preference_id'];
                        $checkoutReady = true;
                        $checkoutMessage = 'Pagamento preparado. Preencha os dados e conclua o pagamento no botão abaixo, sem sair do site.';
                    }
                }
            } else {
                $errors[] = 'N�o foi poss�vel processar seu pedido. Tente novamente.';
            }
        } else {
            $errors[] = 'Erro interno ao criar pedido. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Checkout | Dona Pimenta</title>
  <script src="https://secure.mlstatic.com/sdk/javascript/v1/mercadopago.js"></script>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-[#F9FAFB] pb-24 lg:pb-8">
<?php include 'includes/header.php'; ?>
<main class="max-w-7xl mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-6 text-gray-900">Checkout</h1>
  <?php if ($success): ?>
    <div class="max-w-xl mx-auto bg-green-50 border border-green-200 text-green-800 rounded-xl p-6 mb-6">
      <h2 class="font-semibold text-lg mb-2">Pedido finalizado!</h2>
      <p>Seu pedido foi registrado com sucesso.</p>
      <p class="mt-3">N�mero do pedido: <strong>#<?php echo intval($orderId); ?></strong></p>
      <a href="index.php" class="inline-block mt-4 bg-pimenta-red text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#B22222] transition-colors">Continuar comprando</a>
    </div>
  <?php else: ?>
    <?php if (!empty($errors)): ?>
      <div class="max-w-xl mx-auto bg-red-50 border border-red-200 text-red-800 rounded-xl p-6 mb-6">
        <ul class="list-disc list-inside space-y-2">
          <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <?php if (empty($produtos)): ?>
      <div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6 text-center">
        <p class="text-gray-600 mb-4">Seu carrinho est� vazio.</p>
        <a href="produtos.php" class="bg-pimenta-red text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#B22222] transition-colors">Ir para produtos</a>
      </div>
    <?php else: ?>
      <div class="grid gap-8 lg:grid-cols-[1.5fr_1fr]">
        <form id="checkout-form" class="bg-white p-6 rounded-xl shadow-md" method="post">
          <h2 class="font-semibold text-lg mb-4 text-pimenta-red">Dados para entrega</h2>
          <div class="mb-4">
            <label class="block text-gray-700 mb-1" for="nome">Nome completo</label>
            <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="nome" name="nome" value="<?php echo isset($nome) ? htmlspecialchars($nome) : ''; ?>" required>
          </div>
          <div class="mb-4">
            <label class="block text-gray-700 mb-1" for="endereco">Endereço</label>
            <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="endereco" name="endereco" value="<?php echo isset($endereco) ? htmlspecialchars($endereco) : ''; ?>" required>
          </div>
          <div class="mb-4">
            <label class="block text-gray-700 mb-1" for="cep">CEP</label>
            <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="cep" name="cep" value="<?php echo isset($cep) ? htmlspecialchars($cep) : ''; ?>" required>
          </div>
          <div class="mb-4">
            <label class="block text-gray-700 mb-1" for="telefone">Telefone</label>
            <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="telefone" name="telefone" value="<?php echo isset($telefone) ? htmlspecialchars($telefone) : ''; ?>" required>
          </div>
          <div class="mb-6">
            <label class="block text-gray-700 mb-1">Forma de pagamento</label>
            <div class="flex gap-4 items-center">
              <label class="inline-flex items-center gap-2">
                <input type="radio" name="payment_method" value="card" <?php echo (!isset($paymentMethod) || $paymentMethod === 'card') ? 'checked' : ''; ?>>
                <span>Cartão</span>
              </label>
              <label class="inline-flex items-center gap-2">
                <input type="radio" name="payment_method" value="pix" <?php echo (isset($paymentMethod) && $paymentMethod === 'pix') ? 'checked' : ''; ?>>
                <span>PIX</span>
              </label>
            </div>
          </div>
          <div id="card-fields" class="space-y-4" style="display: <?php echo (!isset($paymentMethod) || $paymentMethod === 'card') ? 'block' : 'none'; ?>;">
            <h2 class="font-semibold text-lg mb-4 text-pimenta-red">Dados do cartão</h2>
            <input type="hidden" name="mp_card_token" id="mp_card_token" value="<?php echo isset($cardToken) ? htmlspecialchars($cardToken) : ''; ?>">
            <input type="hidden" name="mp_payment_method_id" id="mp_payment_method_id" value="<?php echo isset($paymentMethodId) ? htmlspecialchars($paymentMethodId) : ''; ?>">
            <div class="grid gap-4 lg:grid-cols-2">
              <div>
                <label class="block text-gray-700 mb-1" for="cardholderName">Nome (igual ao cartão)</label>
                <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="cardholderName" name="cardholderName" value="<?php echo isset($_POST['cardholderName']) ? htmlspecialchars($_POST['cardholderName']) : ''; ?>">
              </div>
              <div>
                <label class="block text-gray-700 mb-1" for="cardNumber">Número do cartão</label>
                <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="cardNumber" name="cardNumber" inputmode="numeric" autocomplete="cc-number">
              </div>
            </div>
            <div class="grid gap-4 lg:grid-cols-3">
              <div>
                <label class="block text-gray-700 mb-1" for="cardExpirationMonth">Mês</label>
                <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="cardExpirationMonth" name="cardExpirationMonth" inputmode="numeric" maxlength="2" placeholder="MM">
              </div>
              <div>
                <label class="block text-gray-700 mb-1" for="cardExpirationYear">Ano</label>
                <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="cardExpirationYear" name="cardExpirationYear" inputmode="numeric" maxlength="4" placeholder="AAAA">
              </div>
              <div>
                <label class="block text-gray-700 mb-1" for="securityCode">CVV</label>
                <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="securityCode" name="securityCode" inputmode="numeric" maxlength="4">
              </div>
            </div>
            <div class="grid gap-4 lg:grid-cols-2">
              <div>
                <label class="block text-gray-700 mb-1" for="identificationNumber">CPF</label>
                <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="identificationNumber" name="identificationNumber" inputmode="numeric" maxlength="11" value="<?php echo isset($_POST['identificationNumber']) ? htmlspecialchars($_POST['identificationNumber']) : ''; ?>">
              </div>
            </div>
            <input type="hidden" id="identificationType" value="CPF">
            <div id="mp-card-error" class="text-red-600 text-sm mb-4" style="display:none;"></div>
          </div>
          <h2 class="font-semibold text-lg mb-4 text-pimenta-red">Pagamento</h2>
          <p class="text-gray-600 mb-4">Use os campos abaixo para pagar diretamente no site. O Mercado Pago processa a transação em segundo plano.</p>
          <button id="checkout-submit" class="bg-pimenta-red text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#B22222] transition-colors w-full" type="submit">Finalizar pagamento</button>
        </form>
        <?php if ($pixPaymentReady && !empty($pixPaymentData)): ?>
          <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="font-semibold text-lg mb-4 text-pimenta-red">PIX gerado</h2>
            <p class="text-gray-600 mb-4">Use o QR Code abaixo para pagar com seu app bancário ou copie o código.</p>
            <?php if (!empty($pixPaymentData['qr_code_base64'])): ?>
              <div class="flex justify-center mb-4">
                <img src="data:image/png;base64,<?php echo htmlspecialchars($pixPaymentData['qr_code_base64']); ?>" alt="QR Code PIX" class="max-w-full h-auto" />
              </div>
            <?php elseif (!empty($pixPaymentData['qr_code'])): ?>
              <div class="flex justify-center mb-4">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?php echo urlencode($pixPaymentData['qr_code']); ?>" alt="QR Code PIX" class="max-w-full h-auto" />
              </div>
            <?php endif; ?>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700">
              <p class="font-semibold mb-2">Código PIX</p>
              <textarea class="w-full border border-gray-300 rounded-lg p-3 text-sm" rows="4" readonly><?php echo htmlspecialchars($pixPaymentData['qr_code'] ?? ''); ?></textarea>
            </div>
          </div>
        <?php endif; ?>
        <div class="bg-white p-6 rounded-xl shadow-md">
          <h2 class="font-semibold text-lg mb-4 text-gray-900">Resumo do pedido</h2>
          <div class="space-y-4">
            <?php foreach ($produtos as $item): ?>
              <div class="flex justify-between gap-4">
                <div>
                  <p class="font-medium text-gray-900"><?php echo htmlspecialchars($item['nome']); ?></p>
                  <p class="text-sm text-gray-500">Qtd: <?php echo intval($item['quantidade']); ?></p>
                </div>
                <p class="font-semibold text-gray-900">R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></p>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="border-t border-gray-200 mt-6 pt-4">
            <p class="flex justify-between font-semibold text-gray-900">
              <span>Total</span>
              <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
            </p>
          </div>
        </div>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</main>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    Mercadopago.setPublishableKey('<?php echo htmlspecialchars(MERCADO_PAGO_PUBLIC_KEY); ?>');
    const form = document.getElementById('checkout-form');
    const cardFields = document.getElementById('card-fields');
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const cardError = document.getElementById('mp-card-error');
    const submitButton = document.getElementById('checkout-submit');
    const tokenInput = document.getElementById('mp_card_token');
    const paymentMethodIdInput = document.getElementById('mp_payment_method_id');

    function updateCardFields() {
      const cardSelected = document.querySelector('input[name="payment_method"]:checked').value === 'card';
      cardFields.style.display = cardSelected ? 'block' : 'none';
      if (!cardSelected) {
        cardError.style.display = 'none';
      }
      submitButton.textContent = cardSelected ? 'Finalizar pagamento' : 'Gerar PIX';
    }

    paymentRadios.forEach(function (radio) {
      radio.addEventListener('change', updateCardFields);
    });

    updateCardFields();

    form.addEventListener('submit', function (event) {
      const cardSelected = document.querySelector('input[name="payment_method"]:checked').value === 'card';
      if (!cardSelected || tokenInput.value.trim() !== '') {
        return;
      }

      event.preventDefault();
      submitButton.disabled = true;
      cardError.style.display = 'none';

      Mercadopago.createToken(form, function (status, response) {
        if (status === 200 || status === 201) {
          tokenInput.value = response.id;
          paymentMethodIdInput.value = response.payment_method_id || '';
          form.submit();
        } else {
          const message = response.cause ? response.cause.map(function (error) { return error.description; }).join(', ') : 'Não foi possível gerar o token do cartão.';
          cardError.textContent = message;
          cardError.style.display = 'block';
          submitButton.disabled = false;
        }
      });
    });
  });
</script>
<?php include 'includes/footer.php'; ?>
</body>
</html>

