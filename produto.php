<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Produto | Dona Pimenta</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-[#F9FAFB] pb-24 lg:pb-8">
<?php
include 'includes/db.php';
include 'includes/header.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<main class="max-w-3xl mx-auto px-4 py-8"><div class="bg-white rounded-xl shadow p-6 text-center text-pimenta-red font-bold">Produto não encontrado.</div></main>';
    include 'includes/footer.php';
    echo '</body></html>';
    exit;
}
$id = intval($_GET['id']);
$stmt = $conn->prepare('SELECT p.*, c.nome as categoria FROM produtos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo '<main class="max-w-3xl mx-auto px-4 py-8"><div class="bg-white rounded-xl shadow p-6 text-center text-pimenta-red font-bold">Produto não encontrado.</div></main>';
    include 'includes/footer.php';
    echo '</body></html>';
    exit;
}
$produto = $result->fetch_assoc();
?>
<main class="max-w-3xl mx-auto px-4 py-8">
  <div class="bg-white rounded-xl shadow product-card p-6 flex flex-col md:flex-row gap-8">
    <div class="flex-shrink-0 flex items-center justify-center">
      <img src="<?php echo htmlspecialchars($produto['imagem'] ?: 'https://via.placeholder.com/400x400/8B0000/ffffff?text=Mock+Produto'); ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>" class="w-64 h-64 object-cover rounded mb-4 md:mb-0 border border-gray-200">
    </div>
    <div class="flex-1">
      <h1 class="text-2xl font-bold text-pimenta-red mb-2"><?php echo htmlspecialchars($produto['nome']); ?></h1>
      <p class="text-gray-700 mb-2"><?php echo nl2br(htmlspecialchars($produto['descricao'])); ?></p>
      <p class="text-sm text-gray-500 mb-2">Categoria: <?php echo htmlspecialchars($produto['categoria']); ?></p>
      <p class="text-2xl font-bold text-price-red mb-4">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
      <form method="post" action="carrinho.php" class="flex items-center gap-2 add-to-cart-form">
        <input type="hidden" name="produto_id" value="<?php echo $produto['id']; ?>">
        <input type="hidden" name="redirect" value="produto.php?id=<?php echo intval($produto['id']); ?>">
        <label for="qtd" class="mr-2">Quantidade:</label>
        <input type="number" name="quantidade" id="qtd" value="1" min="1" class="w-16 border rounded px-2 py-1 mr-4">
        <button type="submit" class="bg-pimenta-red text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#B22222] transition-colors">Adicionar ao carrinho</button>
      </form>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>

