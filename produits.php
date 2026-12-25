    <!-- ========== PRODUITS ========== -->
    <section id="products">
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