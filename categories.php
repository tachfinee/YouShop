<?php
include __DIR__ . '/categorie/afficher_categorie.php';
include 'header.php';
?>

<!-- ========== CATÉGORIES ========== -->
<section data-page="categories">
  <h1 class="mb-8 text-3xl font-bold tracking-tight text-slate-900">Gestion des catégories</h1>
  <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[20rem_minmax(0,1fr)]">
    <form id="form-category" class="card space-y-4 rounded-2xl border-t-4 border-t-indigo-600 shadow-md" method="post" action="/categorie/ajout_modifier_categorie.php" novalidate>
      <h2 class="form-title text-lg font-semibold text-slate-900"><?= isset($edit_categorie['id']) ? 'Modifier la catégorie' : 'Ajouter une catégorie' ?></h2>
      <!-- <input type="hidden" name="id"> -->
      <div>
        <label class="label" for="c-name">Nom *</label>
        <input type="text" name="id" value="<?=$edit_categorie['id'] ?? null ;?>" hidden>
        <input class="input bg-slate-50 py-2.5 focus:bg-white" id="c-name" name="nom" maxlength="100" value="<?= $edit_categorie['nom'] ?? ''; ?>">
        <p class="error" data-error="name"></p>
      </div>
      <div class="flex gap-2">
        <button class="btn-primary flex-1 shadow-sm active:scale-95" type="submit">Enregistrer</button>
        <button class="btn-secondary active:scale-95" type="reset">Annuler</button>
      </div>
    </form>

    <div class="card overflow-x-auto rounded-2xl p-0 shadow-md">
      <table class="w-full">
        <thead class="border-b border-slate-200 bg-slate-100"><tr><th class="th py-4">Nom</th><th class="th py-4 text-center" colspan="2">Actions</th></tr></thead>
        <tbody id="rows-categories" class="divide-y divide-slate-100">
          <?php foreach ($categories as $categorie): ?>
          <tr class="transition-colors even:bg-slate-50/60 hover:bg-indigo-50/60">
            <td class="td font-medium text-slate-900"><?= htmlspecialchars($categorie['nom']) ?></td>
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

    <!-- <form id="form-category" class="card space-y-4 rounded-2xl border-t-4 border-t-amber-500 shadow-md" method="post" action="/categorie/modifier_categorie_action.php" novalidate>
      <h2 class="form-title text-lg font-semibold text-slate-900">Modifier une catégorie</h2>
      
      <div>
        <label class="label" for="c-name">Nom *</label>
        <input type="text" name="id" value="<?=$edit_categorie['id'] ?? ''; ?>" hidden>
        <input class="input bg-slate-50 py-2.5 focus:bg-white" id="c-name" name="nom" maxlength="100" value="<?= $edit_categorie['nom'] ?? ''; ?>" >
        <p class="error" data-error="name"></p>
      </div>
      <div class="flex gap-2">
        <button class="btn-primary flex-1 shadow-sm active:scale-95" type="submit">Enregistrer</button>
        <button class="btn-secondary active:scale-95" type="reset">Annuler</button>
      </div>
    </form> -->
  </div>
</section>

<?php
include 'footer.php';
?>