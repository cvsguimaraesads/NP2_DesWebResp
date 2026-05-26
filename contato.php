<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Contato | Dona Pimenta</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-[#F9FAFB] pb-24 lg:pb-8">
<?php include 'includes/header.php'; ?>
<main class="max-w-7xl mx-auto px-4 py-8">
  <h1 class="text-2xl font-bold mb-4 text-gray-900">Contato</h1>
  <form class="max-w-lg mx-auto bg-white p-6 rounded-xl shadow-md">
    <div class="mb-4">
      <label class="block text-gray-700 mb-1" for="nome">Nome</label>
      <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="text" id="nome" name="nome" required>
    </div>
    <div class="mb-4">
      <label class="block text-gray-700 mb-1" for="email">E-mail</label>
      <input class="w-full border border-gray-300 rounded-lg px-3 py-2" type="email" id="email" name="email" required>
    </div>
    <div class="mb-4">
      <label class="block text-gray-700 mb-1" for="mensagem">Mensagem</label>
      <textarea class="w-full border border-gray-300 rounded-lg px-3 py-2" id="mensagem" name="mensagem" rows="4" required></textarea>
    </div>
    <button class="bg-pimenta-red text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#B22222] transition-colors" type="submit">Enviar</button>
  </form>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>

