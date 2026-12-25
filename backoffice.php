<?php
  require __DIR__ . '/categorie/afficher_categorie.php';
  
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YouShop — Backoffice</title>
  <!-- Tailwind CSS v4 (CDN de développement) -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style type="text/tailwindcss">
    @utility btn { @apply inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition cursor-pointer; }
    @layer components {
      .card  { @apply rounded-xl border border-slate-200 bg-white p-5 shadow-sm; }
      .label { @apply mb-1 block text-sm font-medium text-slate-700; }
      .input { @apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 aria-invalid:border-red-500; }
      .btn-primary   { @apply btn bg-indigo-600 text-white hover:bg-indigo-700; }
      .btn-secondary { @apply btn border border-slate-300 bg-white text-slate-700 hover:bg-slate-100; }
      .link-edit     { @apply cursor-pointer text-sm font-medium text-indigo-600 hover:underline; }
      .link-delete   { @apply cursor-pointer text-sm font-medium text-red-600 hover:underline; }
      .th    { @apply px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500; }
      .td    { @apply px-4 py-3 text-sm; }
      .error { @apply mt-1 min-h-4 text-xs text-red-600; }
      .nav-link { @apply whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white aria-[current=page]:bg-indigo-600 aria-[current=page]:text-white; }
    }
  </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 md:flex">

  <!-- ========== NAVIGATION ========== -->
  <aside class="sticky top-0 z-10 bg-slate-900 p-4 md:h-screen md:w-60 md:shrink-0 md:overflow-y-auto">
    <p class="mb-4 text-lg font-bold text-white">YouShop <span class="block text-xs font-normal text-slate-400">Backoffice</span></p>
    <nav class="flex gap-1 overflow-x-auto md:flex-col" aria-label="Navigation principale">
      <a class="nav-link" href="#dashboard">Tableau de bord</a>
      <a class="nav-link" href="#products">Produits</a>
      <a class="nav-link" href="categories.php">Catégories</a>
      <a class="nav-link" href="#tags">Tags</a>
    </nav>
  </aside>

  <main class="min-w-0 flex-1 space-y-24 p-4 md:p-8">

    
    <div id="flash" role="status" class="mb-4 hidden rounded-lg border px-4 py-3 text-sm font-medium"></div>

    <!-- ========== TABLEAU DE BORD ========== -->
    <section id="dashboard">
      <h1 class="mb-6 text-2xl font-bold">Tableau de bord</h1>
      <div class="grid gap-4 sm:grid-cols-3">
        <a href="#products" class="card"><p class="text-sm text-slate-500">Produits</p><p id="count-products" class="text-3xl font-bold">0</p></a>
        <a href="#categories" class="card"><p class="text-sm text-slate-500">Catégories</p><p id="count-categories" class="text-3xl font-bold">0</p></a>
        <a href="#tags" class="card"><p class="text-sm text-slate-500">Tags</p><p id="count-tags" class="text-3xl font-bold">0</p></a>
      </div>
    </section>



    



  </main>



</body>
</html>
