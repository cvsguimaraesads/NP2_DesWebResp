<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Dona Pimenta - Cosméticos e Bem-estar</title>
<!-- Tailwind CSS v3 with plugins -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<!-- Google Fonts for a modern sans-serif look -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="style.css" />
</head>
<body class="bg-[#F9FAFB] pb-24 lg:pb-8">
<?php include 'includes/header.php'; ?>
<?php include 'includes/db.php'; ?>
<!-- BEGIN: PromoBanner -->
<section class="bg-gradient-to-r from-[#8B0000] to-[#B22222] py-8 text-white text-center">
<div class="max-w-7xl mx-auto px-4">
<h1 class="text-3xl md:text-4xl font-bold mb-1">Promoção Especial</h1>
<p class="text-sm md:text-base opacity-90">Até 30% OFF em produtos selecionados</p>
</div>
</section>
<!-- END: PromoBanner -->
<main class="max-w-7xl mx-auto px-4 py-8">
<!-- BEGIN: CategoriesNavigation -->
<section class="mb-8" data-purpose="category-list">
<h2 class="text-lg font-bold mb-4 text-gray-900">Categorias</h2>
<div class="flex flex-nowrap overflow-x-auto gap-2 pb-2 no-scrollbar scroll-smooth">
  <a href="produtos.php" class="whitespace-nowrap px-5 py-2 border border-gray-200 rounded-full text-sm font-medium hover:bg-pimenta-red hover:text-white transition-colors bg-white">Todas</a>
  <?php
  $categoryRes = $conn->query('SELECT MIN(id) AS id, nome FROM categorias GROUP BY nome ORDER BY nome');
  if ($categoryRes && $categoryRes->num_rows > 0) {
      while ($cat = $categoryRes->fetch_assoc()) {
  ?>
      <a href="produtos.php?categoria_id=<?php echo intval($cat['id']); ?>" class="whitespace-nowrap px-5 py-2 border border-gray-200 rounded-full text-sm font-medium hover:bg-pimenta-red hover:text-white transition-colors bg-white"><?php echo htmlspecialchars($cat['nome']); ?></a>
  <?php
      }
  }
  ?>
</div>
</section>
<!-- END: CategoriesNavigation -->
<!-- BEGIN: FeaturedProducts -->
<section class="mb-10">
<h2 class="text-lg font-bold mb-5 text-gray-900">Produtos em destaque</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<?php
$sql = "SELECT * FROM produtos ORDER BY criado_em DESC LIMIT 4";
$res = $conn->query($sql);
if ($res && $res->num_rows > 0) {
	while ($p = $res->fetch_assoc()) {
?>
	<article class="product-card bg-white rounded-xl overflow-hidden" data-purpose="featured-card">
		<div class="h-44 overflow-hidden bg-gray-100 flex items-center justify-center">
			<a href="produto.php?id=<?php echo $p['id']; ?>">
				<img alt="<?php echo htmlspecialchars($p['nome']); ?>" class="w-full h-full object-cover" src="<?php echo htmlspecialchars($p['imagem']); ?>"/>
			</a>
		</div>
		<div class="p-4">
			<h3 class="font-semibold text-gray-900 text-sm">
				<a href="produto.php?id=<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nome']); ?></a>
			</h3>
			<p class="font-bold text-price-red text-base">R$ <?php echo number_format($p['preco'], 2, ',', '.'); ?></p>
		</div>
	</article>
<?php
	}
} else {
	echo '<p class="col-span-2 text-center text-gray-500">Nenhum produto cadastrado.</p>';
}
?>
</div>
</section>
<!-- END: FeaturedProducts -->
<!-- BEGIN: BestSellers -->
<section class="mb-12">
<h2 class="text-lg font-bold mb-5 text-gray-900">Mais vendidos</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<!-- Best Seller 1 -->
<article class="product-card bg-white rounded-xl overflow-hidden">
<div class="h-44 overflow-hidden bg-gray-100">
<img alt="Perfume Sensual" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida/ADBb0ujeqTaznMkmjsmjvruK_HDy-YLTOpLuaozHW-_aKzTJX9Dtf6GyjGasawrDhfqySop2zsZ7c9A2mBbHKE0glcvJTSTPu3-5Xdyoh46RvUX5mimRffz5Wb5uONnq-20aTWUx78gR83YHLNoaJam0BBXXJLyCAMrfP9D1p1M_43RVkgty9fccXgYR3etUAMbDskY6y4t950RLnOKxPn0DRdfc1vARw24962f3aHoX5V2uurXYWLvaDhKUVS7Ac0xsLlmaP2P6PtQv"/>
</div>
<div class="p-4">
<h3 class="font-semibold text-gray-900 text-sm">Perfume Sensual Premium</h3>
<div class="flex items-center gap-1 my-1">
<svg class="w-3 h-3 text-yellow-400 fill-current" viewbox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
<span class="text-gray-500 text-xs">4.9</span>
</div>
<p class="font-bold text-price-red text-base">R$ 149,90</p>
</div>
</article>
<!-- Best Seller 2 -->
<article class="product-card bg-white rounded-xl overflow-hidden">
<div class="h-44 overflow-hidden bg-gray-100">
<img alt="Kit Bem-Estar" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida/ADBb0ujeqTaznMkmjsmjvruK_HDy-YLTOpLuaozHW-_aKzTJX9Dtf6GyjGasawrDhfqySop2zsZ7c9A2mBbHKE0glcvJTSTPu3-5Xdyoh46RvUX5mimRffz5Wb5uONnq-20aTWUx78gR83YHLNoaJam0BBXXJLyCAMrfP9D1p1M_43RVkgty9fccXgYR3etUAMbDskY6y4t950RLnOKxPn0DRdfc1vARw24962f3aHoX5V2uurXYWLvaDhKUVS7Ac0xsLlmaP2P6PtQv"/>
</div>
<div class="p-4">
<h3 class="font-semibold text-gray-900 text-sm">Kit Bem-Estar Completo</h3>
<div class="flex items-center gap-1 my-1">
<svg class="w-3 h-3 text-yellow-400 fill-current" viewbox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
<span class="text-gray-500 text-xs">4.7</span>
</div>
<p class="font-bold text-price-red text-base">R$ 199,90</p>
</div>
</article>
<!-- Best Seller 3 -->
<article class="product-card bg-white rounded-xl overflow-hidden">
<div class="h-44 overflow-hidden bg-gray-100">
<img alt="Lingerie Luxo" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida/ADBb0ujeqTaznMkmjsmjvruK_HDy-YLTOpLuaozHW-_aKzTJX9Dtf6GyjGasawrDhfqySop2zsZ7c9A2mBbHKE0glcvJTSTPu3-5Xdyoh46RvUX5mimRffz5Wb5uONnq-20aTWUx78gR83YHLNoaJam0BBXXJLyCAMrfP9D1p1M_43RVkgty9fccXgYR3etUAMbDskY6y4t950RLnOKxPn0DRdfc1vARw24962f3aHoX5V2uurXYWLvaDhKUVS7Ac0xsLlmaP2P6PtQv"/>
</div>
<div class="p-4">
<h3 class="font-semibold text-gray-900 text-sm">Lingerie de Luxo</h3>
<div class="flex items-center gap-1 my-1">
<svg class="w-3 h-3 text-yellow-400 fill-current" viewbox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
<span class="text-gray-500 text-xs">4.8</span>
</div>
<p class="font-bold text-price-red text-base">R$ 129,90</p>
</div>
</article>
</div>
</section>
<!-- END: BestSellers -->
</main>
<!-- BEGIN: BottomNavigation -->
<nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 shadow-[0_-4px_12px_rgba(0,0,0,0.05)] z-[60]" data-purpose="bottom-nav">
<div class="flex justify-around items-center h-16">
<a class="flex flex-col items-center gap-1 text-[#8B0000]" href="#">
<svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg>
<span class="text-[10px] font-medium">Home</span>
</a>
<a class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B0000]" href="#">
<svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h7" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg>
<span class="text-[10px] font-medium">Categorias</span>
</a>
<a class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B0000]" href="#">
<svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg>
<span class="text-[10px] font-medium">Carrinho</span>
</a>
<a class="flex flex-col items-center gap-1 text-gray-400 hover:text-[#8B0000]" href="#">
<svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg>
<span class="text-[10px] font-medium">Perfil</span>
</a>
</div>
</nav>
<!-- END: BottomNavigation -->
<?php include 'includes/footer.php'; ?>
</body></html>

