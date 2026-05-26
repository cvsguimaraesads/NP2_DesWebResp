<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'], $_POST['produto_id'], $_POST['quantidade'])) {
    $produto_id = intval($_POST['produto_id']);
    $quantidade = max(1, intval($_POST['quantidade']));
    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }
    if (isset($_SESSION['carrinho'][$produto_id])) {
        $_SESSION['carrinho'][$produto_id] += $quantidade;
    } else {
        $_SESSION['carrinho'][$produto_id] = $quantidade;
    }
    $produto_nome = 'Produto';
    $stmt = $conn->prepare('SELECT nome FROM produtos WHERE id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $produto_id);
        $stmt->execute();
        $stmt->bind_result($nome);
        if ($stmt->fetch()) {
            $produto_nome = $nome;
        }
        $stmt->close();
    }
    $cart_count = array_sum($_SESSION['carrinho']);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => $produto_nome . ' adicionado ao carrinho.',
        'cart_count' => $cart_count,
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Carrinho | Dona Pimenta</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-[#F9FAFB] pb-24 lg:pb-8">
<?php
// Atualizar quantidade
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar'])) {
    foreach ($_POST['qtd'] as $pid => $qtd) {
        $_SESSION['carrinho'][intval($pid)] = max(1, intval($qtd));
    }
    header('Location: carrinho.php?toast=atualizado');
    exit;
}
// Adicionar produto ao carrinho
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produto_id'], $_POST['quantidade'])) {
    $produto_id = intval($_POST['produto_id']);
    $quantidade = max(1, intval($_POST['quantidade']));
    if (!isset($_SESSION['carrinho'])) {
        $_SESSION['carrinho'] = [];
    }
    if (isset($_SESSION['carrinho'][$produto_id])) {
        $_SESSION['carrinho'][$produto_id] += $quantidade;
    } else {
        $_SESSION['carrinho'][$produto_id] = $quantidade;
    }
    $produto_nome = 'Produto';
    $stmt = $conn->prepare('SELECT nome FROM produtos WHERE id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $produto_id);
        $stmt->execute();
        $stmt->bind_result($nome);
        if ($stmt->fetch()) {
            $produto_nome = $nome;
        }
        $stmt->close();
    }
    $redirect = 'carrinho.php';
    if (!empty($_POST['redirect'])) {
        $candidate = filter_var($_POST['redirect'], FILTER_SANITIZE_URL);
        if (strpos($candidate, '://') === false && strpos($candidate, 'javascript:') === false && $candidate !== '') {
            $redirect = $candidate;
        }
    }
    $separator = strpos($redirect, '?') === false ? '?' : '&';
    header('Location: ' . $redirect . $separator . 'toast=adicionado&msg=' . urlencode($produto_nome . ' adicionado ao carrinho.'));
    exit;
}
// Remover produto
if (isset($_GET['remover'])) {
    $remover = intval($_GET['remover']);
    $produto_nome = 'Produto removido';
    $stmt = $conn->prepare('SELECT nome FROM produtos WHERE id = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('i', $remover);
        $stmt->execute();
        $stmt->bind_result($nome);
        if ($stmt->fetch()) {
            $produto_nome = $nome;
        }
        $stmt->close();
    }
    unset($_SESSION['carrinho'][$remover]);
    header('Location: carrinho.php?toast=removido&msg=' . urlencode($produto_nome . ' removido do carrinho.'));
    exit;
}
// Limpar carrinho inteiro
if (isset($_GET['limpar'])) {
    $_SESSION['carrinho'] = [];
    header('Location: carrinho.php?toast=limpo');
    exit;
}
// Listar produtos do carrinho
$produtos = [];
$total = 0;
if (!empty($_SESSION['carrinho'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['carrinho'])));
    $sql = "SELECT * FROM produtos WHERE id IN ($ids)";
    $res = $conn->query($sql);
    while ($p = $res->fetch_assoc()) {
        $p['quantidade'] = $_SESSION['carrinho'][$p['id']];
        $p['subtotal'] = $p['quantidade'] * $p['preco'];
        $produtos[] = $p;
        $total += $p['subtotal'];
    }
}
?>
<?php include 'includes/header.php'; ?>
<main class="max-w-7xl mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-6 text-gray-900">Carrinho de Compras</h1>
  <div class="bg-white rounded-xl p-6 shadow mb-6">
    <?php if (empty($produtos)): ?>
      <div class="flex flex-col items-center justify-center py-12">
        <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="7" cy="21" r="1"/><circle cx="20" cy="21" r="1"/></svg>
        <p class="text-center text-gray-500 text-lg mb-2">Seu carrinho está vazio.</p>
        <a href="produtos.php" class="mt-2 bg-pimenta-red text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#B22222] transition-colors">Ver produtos</a>
      </div>
    <?php else: ?>
    <form id="cartForm" method="post">
    <div class="overflow-x-auto">
    <table class="w-full text-left">
      <thead>
        <tr class="border-b">
          <th class="py-2">Produto</th>
          <th class="py-2">Preço</th>
          <th class="py-2">Quantidade</th>
          <th class="py-2">Subtotal</th>
          <th class="py-2"></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produtos as $p): ?>
        <tr class="border-b hover:bg-gray-50" data-price="<?php echo htmlspecialchars($p['preco']); ?>">
          <td class="py-2 flex items-center gap-3">
            <?php if (!empty($p['imagem'])): ?>
              <img src="<?php echo htmlspecialchars($p['imagem']); ?>" alt="<?php echo htmlspecialchars($p['nome']); ?>" class="w-14 h-14 object-cover rounded shadow border">
            <?php else: ?>
              <img src="https://via.placeholder.com/100x100/8B0000/ffffff?text=Mock" alt="Imagem mock" class="w-14 h-14 object-cover rounded shadow border">
            <?php endif; ?>
            <span class="font-semibold text-gray-900"><?php echo htmlspecialchars($p['nome']); ?></span>
          </td>
          <td class="py-2">R$ <?php echo number_format($p['preco'],2,',','.'); ?></td>
          <td class="py-2">
            <input type="number" name="qtd[<?php echo $p['id']; ?>]" value="<?php echo $p['quantidade']; ?>" min="1" data-price="<?php echo htmlspecialchars($p['preco']); ?>" class="w-16 border border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-pimenta-red cart-quantity-input">
          </td>
          <td class="py-2 cart-subtotal">R$ <?php echo number_format($p['subtotal'],2,',','.'); ?></td>
          <td class="py-2"><a href="carrinho.php?remover=<?php echo $p['id']; ?>" class="text-pimenta-red font-bold hover:underline">Remover</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <div class="flex flex-col md:flex-row md:justify-between items-center mt-6 gap-4">
      <button type="submit" name="atualizar" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 transition-colors">Atualizar carrinho</button>
      <span class="font-bold text-lg">Total: <span id="cartTotalValue" class="text-price-red">R$ <?php echo number_format($total,2,',','.'); ?></span></span>
    </div>
    </form>
    <div class="flex flex-col gap-3 md:flex-row md:justify-between mt-6">
      <a href="carrinho.php?limpar=1" class="inline-block bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-200 transition-colors">Limpar carrinho</a>
      <a href="checkout.php" class="inline-block bg-pimenta-red text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#B22222] transition-colors">Finalizar compra</a>
    </div>
    <?php endif; ?>
  </div>
</main>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const cartForm = document.getElementById('cartForm');
    const totalElement = document.getElementById('cartTotalValue');
    const quantityInputs = document.querySelectorAll('.cart-quantity-input');
    let autoSubmitTimeout;

    function formatBrazilian(value) {
      return value.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function recalculateCart() {
      let total = 0;
      quantityInputs.forEach((input) => {
        const row = input.closest('tr');
        const price = parseFloat(input.dataset.price || '0');
        let quantity = parseInt(input.value, 10);
        if (isNaN(quantity) || quantity < 1) {
          quantity = 1;
          input.value = quantity;
        }
        const subtotal = price * quantity;
        total += subtotal;
        const subtotalCell = row.querySelector('.cart-subtotal');
        if (subtotalCell) {
          subtotalCell.textContent = 'R$ ' + formatBrazilian(subtotal);
        }
      });
      if (totalElement) {
        totalElement.textContent = 'R$ ' + formatBrazilian(total);
      }
    }

    function scheduleAutoSubmit() {
      if (!cartForm) return;
      clearTimeout(autoSubmitTimeout);
      autoSubmitTimeout = setTimeout(() => {
        cartForm.submit();
      }, 1800);
    }

    quantityInputs.forEach((input) => {
      input.addEventListener('input', () => {
        recalculateCart();
        scheduleAutoSubmit();
      });
      input.addEventListener('blur', () => {
        scheduleAutoSubmit();
      });
      input.addEventListener('change', () => {
        recalculateCart();
      });
    });
  });
</script>
<?php include 'includes/footer.php'; ?>
</body>
</html>

