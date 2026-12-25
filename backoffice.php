<?php
include 'header.php';
?>

    <!-- ========== TABLEAU DE BORD ========== -->
    <section id="dashboard">
      <h1 class="mb-6 text-2xl font-bold">Tableau de bord</h1>
      <div class="grid gap-4 sm:grid-cols-3">
        <a href="#products" class="card"><p class="text-sm text-slate-500">Produits</p><p id="count-products" class="text-3xl font-bold">0</p></a>
        <a href="#categories" class="card"><p class="text-sm text-slate-500">Catégories</p><p id="count-categories" class="text-3xl font-bold">0</p></a>
        <a href="#tags" class="card"><p class="text-sm text-slate-500">Tags</p><p id="count-tags" class="text-3xl font-bold">0</p></a>
      </div>
    </section>



    
<?php

include 'footer.php';
?>