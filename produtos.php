<?php
session_start();
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Produtos | Dona Pimenta</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-[#F9FAFB] pb-24 lg:pb-8">
<?php include 'includes/header.php'; ?>
<main class="max-w-7xl mx-auto px-4 py-8">
  <?php
  $categoriaId = intval($_GET['categoria_id'] ?? 0);
  $busca = trim($_GET['busca'] ?? '');
  $where = [];
  $params = [];
  $types = '';

  if ($categoriaId > 0) {
      $where[] = 'p.categoria_id = ?';
      $types .= 'i';
      $params[] = $categoriaId;
  }

  if ($busca !== '') {
      $searchTerm = '%' . $busca . '%';
      $where[] = '(p.nome LIKE ? OR p.descricao LIKE ? OR c.nome LIKE ?)';
      $types .= 'sss';
      $params[] = $searchTerm;
      $params[] = $searchTerm;
      $params[] = $searchTerm;
  }

  $sql = "SELECT p.*, c.nome AS categoria FROM produtos p LEFT JOIN categorias c ON p.categoria_id = c.id";
  if (!empty($where)) {
      $sql .= ' WHERE ' . implode(' AND ', $where);
  }
  $sql .= ' ORDER BY p.criado_em DESC';

  $stmt = $conn->prepare($sql);
  if ($stmt) {
      if (!empty($types)) {
          $stmt->bind_param($types, ...$params);
      }
      $stmt->execute();
      $res = $stmt->get_result();
  } else {
      $res = $conn->query($sql);
  }

  $categories = $conn->query('SELECT MIN(id) AS id, nome FROM categorias GROUP BY nome ORDER BY nome');
  $categoryList = [];
  if ($categories && $categories->num_rows > 0) {
      while ($catRow = $categories->fetch_assoc()) {
          $categoryList[] = $catRow;
      }
  }
  ?>

  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div class="flex-1">
      <h1 class="text-2xl font-bold text-gray-900">Produtos</h1>
      <?php if ($categoriaId > 0 && !empty($categoryList)):
          $categoryLabel = null;
          foreach ($categoryList as $cat) {
              if (intval($cat['id']) === $categoriaId) {
                  $categoryLabel = $cat['nome'];
                  break;
              }
          }
      ?>
        <?php if ($categoryLabel): ?>
          <p class="text-sm text-gray-500 mt-2">Filtrando por categoria: <span class="font-semibold text-gray-700"><?php echo htmlspecialchars($categoryLabel); ?></span></p>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    <form method="get" class="flex gap-2 w-full md:w-auto">
      <?php if ($categoriaId > 0): ?>
        <input type="hidden" name="categoria_id" value="<?php echo $categoriaId; ?>">
      <?php endif; ?>
      <input type="search" name="busca" value="<?php echo htmlspecialchars($busca); ?>" placeholder="Buscar produtos..." class="w-full md:w-80 rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-900 focus:border-pimenta-red focus:ring-pimenta-red/10" />
      <button type="submit" class="bg-pimenta-red text-white px-4 py-2 rounded-lg font-semibold hover:bg-[#B22222] transition-colors">Filtrar</button>
    </form>
  </div>

  <div class="flex flex-nowrap overflow-x-auto gap-2 mb-6 pb-2 no-scrollbar scroll-smooth">
    <a href="produtos.php" class="whitespace-nowrap px-4 py-2 rounded-full border border-gray-200 text-sm font-medium hover:bg-pimenta-red hover:text-white transition-colors <?php echo $categoriaId === 0 ? 'bg-pimenta-red text-white' : 'bg-white text-gray-900'; ?>">Todas</a>
    <?php if (!empty($categoryList)): ?>
      <?php foreach ($categoryList as $cat): ?>
        <a href="produtos.php?categoria_id=<?php echo intval($cat['id']); ?>" class="whitespace-nowrap px-4 py-2 rounded-full border border-gray-200 text-sm font-medium hover:bg-pimenta-red hover:text-white transition-colors <?php echo $categoriaId === intval($cat['id']) ? 'bg-pimenta-red text-white' : 'bg-white text-gray-900'; ?>"><?php echo htmlspecialchars($cat['nome']); ?></a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php
    if ($res && $res->num_rows > 0):
      while ($produto = $res->fetch_assoc()):
    ?>
      <div class="bg-white rounded-xl p-6 shadow product-card flex flex-col">
        <img src="<?php echo htmlspecialchars($produto['imagem'] ?: 'https://via.placeholder.com/400x300/8B0000/ffffff?text=Mock+Produto'); ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>" class="w-full h-40 object-cover rounded mb-4">
        <h2 class="font-semibold text-lg text-pimenta-red mb-1"><?php echo htmlspecialchars($produto['nome']); ?></h2>
        <p class="text-gray-500 text-sm mb-3 line-clamp-3"><?php echo htmlspecialchars($produto['descricao']); ?></p>
        <p class="font-bold text-price-red text-xl mb-4">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
        <div class="mt-auto flex flex-col gap-2">
          <form action="carrinho.php" method="post" class="flex gap-2 add-to-cart-form">
            <input type="hidden" name="produto_id" value="<?php echo intval($produto['id']); ?>">
            <input type="hidden" name="quantidade" value="1">
            <input type="hidden" name="redirect" value="produtos.php">
            <button type="submit" class="w-full bg-pimenta-red text-white px-4 py-2 rounded-lg font-semibold hover:bg-[#B22222] transition-colors">Adicionar ao carrinho</button>
          </form>
          <a href="produto.php?id=<?php echo intval($produto['id']); ?>" class="block text-center text-sm text-[#8B0000] border border-[#8B0000] rounded-lg px-3 py-2 hover:bg-[#8B0000] hover:text-white transition-colors">Ver detalhes</a>
        </div>
      </div>
    <?php
      endwhile;
    else:
    ?>
      <div class="col-span-1 md:col-span-3 bg-white rounded-xl p-6 shadow text-center text-gray-500">
        Nenhum produto encontrado no momento.
      </div>
    <?php endif; ?>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>

