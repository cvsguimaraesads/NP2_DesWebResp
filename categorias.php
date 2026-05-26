<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Categorias | Dona Pimenta</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-[#F9FAFB] pb-24 lg:pb-8">
<?php include 'includes/header.php'; ?>
<main class="max-w-7xl mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-4 text-gray-900">Categorias</h1>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl p-6 shadow product-card">
      <h2 class="font-semibold text-lg text-pimenta-red mb-2">Lingerie</h2>
      <p class="text-gray-700">Sensualidade e conforto para todos os estilos.</p>
    </div>
    <div class="bg-white rounded-xl p-6 shadow product-card">
      <h2 class="font-semibold text-lg text-pimenta-red mb-2">Óleos e Lubrificantes</h2>
      <p class="text-gray-700">Produtos para massagem, prazer e bem-estar.</p>
    </div>
    <div class="bg-white rounded-xl p-6 shadow product-card">
      <h2 class="font-semibold text-lg text-pimenta-red mb-2">Cosméticos</h2>
      <p class="text-gray-700">Cuidados com o corpo e autoestima.</p>
    </div>
    <div class="bg-white rounded-xl p-6 shadow product-card">
      <h2 class="font-semibold text-lg text-pimenta-red mb-2">Perfumes</h2>
      <p class="text-gray-700">Aromas envolventes para todos os momentos.</p>
    </div>
    <div class="bg-white rounded-xl p-6 shadow product-card">
      <h2 class="font-semibold text-lg text-pimenta-red mb-2">Ambiente</h2>
      <p class="text-gray-700">Velas, essências e itens para criar clima.</p>
    </div>
    <div class="bg-white rounded-xl p-6 shadow product-card">
      <h2 class="font-semibold text-lg text-pimenta-red mb-2">Kits</h2>
      <p class="text-gray-700">Combinações especiais para presentear ou inovar.</p>
    </div>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>

