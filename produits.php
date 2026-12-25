    <?php
      include __DIR__ . '/produits/afficher_produits.php';
      include 'header.php';
      include __DIR__ . '/tags/afficher_tags.php';
    ?>
    
    
    <!-- ========== PRODUITS ========== -->
    <section id="products">
      <h1 class="mb-6 text-2xl font-bold">Gestion des produits</h1>
      <div class="flex flex-col gap-6">

        <form id="form-product" class="rounded-2xl border-t-4 border-t-blue-600 shadow-md card space-y-3" method="post" action="" enctype="multipart/form-data" novalidate>
          <h2 class="form-title font-semibold"><?= isset($edit_produit['id']) ? 'Modifier le produit' : 'Ajouter un produit' ?></h2>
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
            <div class="flex flex-wrap gap-2">
              <?php foreach($all_tags as $one_tag):?>
            <input type="checkbox" 
                   name="tags[]" 
                   value="<?= $one_tag['id']?>">
            <label class="flex items-center gap-1 rounded-full border border-slate-300 px-3 py-1 text-sm has-checked:bg-indigo-50" for="checkbox1"><?= $one_tag['nom']?></label>
            <?php endforeach;?>
            </div>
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
              <tbody id="rows-products" class="divide-y divide-slate-100">
                <?php foreach($produits as $produit) :?>
                  <tr>
                    <td class="td font-medium text-slate-900"><?= htmlspecialchars($produit['nom_produit']) ?></td>
                    <td class="td font-medium text-slate-900"><?= htmlspecialchars($produit['prix']) ?> DH</td>
                    <td class="td font-medium text-slate-900"><?= htmlspecialchars($produit['nom_categorie']) ?></td>
                    <td class="td font-medium text-slate-900">

                        <div class="flex gap-2">
                        <?php 
                          $tags=explode(",",$produit['nom_tag']);
                          foreach($tags as $tag) :
                        ?>
                          <span class="inline-flex whitespace-nowrap rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-200">
                            <?=$tag;?>
                          </span>
                      <?php
                        endforeach;
                      ?> 
                        </div>

                    </td>
                                <td class="w-px py-3 pl-4 pr-1">
              <form method="post" action="/categorie/supprimer_categorie.php">
                <input type="text" name="id" value="<?=$categorie['id'] ?>" hidden>
                <input type="submit" value="Supprimer" class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-sm font-medium text-red-700 transition hover:bg-red-600 hover:text-white">
              </form>
            </td>
            <td class="w-px py-3 pl-1 pr-4">
              <form method="get" action="/categorie/modifier_categorie.php">
                <input type="text" name="id" value="<?=$categorie['id'] ?>" hidden>
                <input type="submit" value="Modifier" class="cursor-pointer rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-700 transition hover:bg-indigo-600 hover:text-white">
              </form>

            </td>
                  </tr>
                  <?php endforeach; ?>



              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
<?php
    include 'footer.php';
?>