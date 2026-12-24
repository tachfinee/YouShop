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
  <aside class="min-w-0 bg-slate-900 p-4 md:min-h-screen md:w-60 md:shrink-0">
    <p class="mb-4 text-lg font-bold text-white">YouShop <span class="block text-xs font-normal text-slate-400">Backoffice</span></p>
    <nav class="flex gap-1 overflow-x-auto md:flex-col" aria-label="Navigation principale">
      <a class="nav-link" href="#dashboard">Tableau de bord</a>
      <a class="nav-link" href="#products">Produits</a>
      <a class="nav-link" href="#categories">Catégories</a>
      <a class="nav-link" href="#tags">Tags</a>
    </nav>
  </aside>

  <main class="min-w-0 flex-1 p-4 md:p-8">

    
    <div id="flash" role="status" class="mb-4 hidden rounded-lg border px-4 py-3 text-sm font-medium"></div>

    <!-- ========== TABLEAU DE BORD ========== -->
    <section data-page="dashboard">
      <h1 class="mb-6 text-2xl font-bold">Tableau de bord</h1>
      <div class="grid gap-4 sm:grid-cols-3">
        <a href="#products" class="card"><p class="text-sm text-slate-500">Produits</p><p id="count-products" class="text-3xl font-bold">0</p></a>
        <a href="#categories" class="card"><p class="text-sm text-slate-500">Catégories</p><p id="count-categories" class="text-3xl font-bold">0</p></a>
        <a href="#tags" class="card"><p class="text-sm text-slate-500">Tags</p><p id="count-tags" class="text-3xl font-bold">0</p></a>
      </div>
    </section>

    <!-- ========== PRODUITS ========== -->
    <section data-page="products" hidden>
      <h1 class="mb-6 text-2xl font-bold">Gestion des produits</h1>
      <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[22rem_minmax(0,1fr)]">

        <form id="form-product" class="card min-w-0 space-y-3" method="post" action="" enctype="multipart/form-data" novalidate>
          <h2 class="form-title font-semibold">Ajouter un produit</h2>
          <input type="hidden" name="id">
          <div>
            <label class="label" for="p-name">Nom *</label>
            <input class="input" id="p-name" name="name" maxlength="150">
            <p class="error" data-error="name"></p>
          </div>
          <div>
            <label class="label" for="p-price">Prix (DH) *</label>
            <input class="input" id="p-price" name="price" type="number" min="0.01" step="0.01">
            <p class="error" data-error="price"></p>
          </div>
          <div>
            <label class="label" for="p-category">Catégorie *</label>
            <select class="input" id="p-category" name="category_id"></select>
            <p class="error" data-error="category_id"></p>
          </div>
          <fieldset class="min-w-0">
            <legend class="label">Tags</legend>
            <div id="p-tags" class="flex flex-wrap gap-2"></div>
          </fieldset>
          <div>
            <label class="label" for="p-description">Description *</label>
            <textarea class="input" id="p-description" name="description" rows="4"></textarea>
            <p class="error" data-error="description"></p>
          </div>
          <div>
            <label class="label" for="p-image">Image (JPG, PNG ou WebP, 2 Mo max)</label>
            <input class="input" id="p-image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
            <p class="error" data-error="image"></p>
          </div>
          <div class="flex gap-2">
            <button class="btn-primary" type="submit">Enregistrer</button>
            <button class="btn-secondary" type="reset">Annuler</button>
          </div>
        </form>

        <div class="card min-w-0 p-0">
          <div class="border-b border-slate-200 p-4">
            <label class="sr-only" for="search">Rechercher un produit</label>
            <input class="input max-w-sm" id="search" type="search" placeholder="Rechercher un produit par nom…">
          </div>
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-slate-50">
                <tr><th class="th">Produit</th><th class="th">Prix</th><th class="th">Catégorie</th><th class="th">Tags</th><th class="th">Actions</th></tr>
              </thead>
              <tbody id="rows-products" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    
<?php require?>

    <!-- ========== TAGS ========== -->
    <section data-page="tags" hidden>
      <h1 class="mb-6 text-2xl font-bold">Gestion des tags</h1>
      <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[20rem_minmax(0,1fr)]">
        <form id="form-tag" class="card space-y-3" method="post" action="" novalidate>
          <h2 class="form-title font-semibold">Ajouter un tag</h2>
          <input type="hidden" name="id">
          <div>
            <label class="label" for="t-name">Nom *</label>
            <input class="input" id="t-name" name="name" maxlength="50">
            <p class="error" data-error="name"></p>
          </div>
          <div class="flex gap-2">
            <button class="btn-primary" type="submit">Enregistrer</button>
            <button class="btn-secondary" type="reset">Annuler</button>
          </div>
        </form>
        <div class="card overflow-x-auto p-0">
          <table class="w-full">
            <thead class="bg-slate-50"><tr><th class="th">Nom</th><th class="th">Produits</th><th class="th">Actions</th></tr></thead>
            <tbody id="rows-tags" class="divide-y divide-slate-100"></tbody>
          </table>
        </div>
      </div>
    </section>
  </main>

  <!-- DÉMO : données en mémoire, à remplacer par PHP + MySQL -->
<script>
  const pages = ['products', 'categories', 'tags'];

  function navigate() {
    const hash = location.hash.slice(1);
    const page = pages.includes(hash) ? hash : 'dashboard';
    document.querySelectorAll('[data-page]').forEach(s => s.hidden = s.dataset.page !== page);
    document.querySelectorAll('.nav-link').forEach(a => a.hash === '#' + page
      ? a.setAttribute('aria-current', 'page')
      : a.removeAttribute('aria-current'));
  }

  window.addEventListener('hashchange', navigate);
  navigate();
</script>
</body>
</html>
