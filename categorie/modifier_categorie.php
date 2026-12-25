<?php
require __DIR__ . '/../database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);


if(isset($id)){
    if (!$id || $id < 1) {
        http_response_code(400);
        exit('Identifiant invalide');
    }
    $stmt = $pdo->prepare('SELECT * FROM categorie WHERE id = ?');
    $stmt->execute([$id]);
    $edit_categorie = $stmt->fetch();
    if (!$edit_categorie) {
        http_response_code(404);
        exit('Produit introuvable');
    }


 

    
    
}

header ("location: ./../backoffice.php#categorie");


?>


<!-- <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YouShop — Backoffice</title>
  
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
<body>
    <form id="form-category" class="card space-y-4 rounded-2xl border-t-4 border-t-amber-500 shadow-md" method="post" action="/categorie/modifier_categorie_action.php" novalidate>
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
    </form>
</body>
</html>  -->