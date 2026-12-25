    <?php
    include 'header.php';
    ?>
    
    <!-- ========== TAGS ========== -->
    <section id="tags">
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

    <?php
    include 'footer.php';
    ?>