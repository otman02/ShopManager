

<?php
$host="localhost";
$user="root";
$password="";
$dbname="shopmanager";

try{
$sdn="mysql:host=".$host.";dbname=".$dbname;

$pdo = new PDO ($sdn,$user,$password);

$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_OBJ);

$stmta=$pdo->query("SELECT p.*, c.nom AS categorie_nom,
    GROUP_CONCAT(t.nom SEPARATOR ',') AS tags
    FROM produits p
    LEFT JOIN categories c ON c.id = p.categorie_id
    LEFT JOIN tage_produit tp ON tp.id_produit = p.id
    LEFT JOIN tages t ON t.id = tp.id_tage
    GROUP BY p.id, c.nom");

$produits=$stmta->fetchAll();

$stmtb=$pdo->query("SELECT *FROM categories");
$categories=$stmtb->fetchAll();

$stmtc=$pdo->query("SELECT *FROM tages");
$tages=$stmtc->fetchAll();


}
catch(PDOException $error){
    echo "database error: " . $error->getMessage();
    die();
}



?>





<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ShopManager - Boutique en ligne</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">


  <header class="sticky top-0 z-10 bg-slate-900 shadow-md">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
      <a href="bayer.php" class="text-3xl font-extrabold text-white">Your<span class="text-orange-400">Store</span></a>
      <nav class="flex items-center gap-4 text-sm font-medium">
        <a href="sealer.php" class="hidden text-slate-200 hover:text-orange-400 sm:block">Catalogue</a>
        <a href="panier.html" class="inline-flex items-center gap-2 rounded-full bg-orange-500 px-4 py-2 font-semibold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2 focus:ring-offset-slate-900">
          Panier
          <span class="rounded-full bg-white px-2 text-xs font-bold text-orange-600">0</span>
        </a>
      </nav>
    </div>
  </header>

  <!-- Bannière -->
  <section class="bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-900">
    <div class="mx-auto max-w-6xl px-4 py-10 sm:py-14">
      <p class="inline-block rounded-full bg-orange-500 px-3 py-1 text-xs font-bold text-white">Offres de la semaine</p>
      <h1 class="mt-4 max-w-xl text-3xl font-extrabold text-white sm:text-5xl">Les meilleurs produits au meilleur prix</h1>
      <p class="mt-3 max-w-lg text-slate-300">Trouvez rapidement ce qu'il vous faut et ajoutez-le à votre panier, sans créer de compte.</p>
      <a href="#produits" class="mt-6 inline-block rounded-md bg-orange-500 px-6 py-3 font-bold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300">Voir les produits</a>
    </div>
  </section>

  <main id="produits" class="mx-auto max-w-6xl px-4 py-8">

    <!-- Recherche et filtres -->
    <form action="index.php" method="get" class="-mt-14 grid gap-4 rounded-xl bg-white p-4 shadow-lg sm:grid-cols-2 lg:grid-cols-4">
      <div class="sm:col-span-2 lg:col-span-1">
        <label for="q" class="mb-1 block text-sm font-semibold">Nom du produit</label>
        <input id="q" name="q" type="search" placeholder="Ex : casque audio"
          class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
      </div>
      <div>
        <label for="categorie" class="mb-1 block text-sm font-semibold">Catégorie</label>
        <select id="categorie" name="categorie"
          class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
          <option value="">Toutes les catégories</option>
          <option value="1">Électronique</option>
          <option value="2">Maison</option>
          <option value="3">Sport</option>
        </select>
      </div>
      <div>
        <label for="tag" class="mb-1 block text-sm font-semibold">Tag</label>
        <select id="tag" name="tag"
          class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
          <option value="">Tous les tags</option>
          <option value="1">Nouveauté</option>
          <option value="2">Promo</option>
          <option value="3">Populaire</option>
        </select>
      </div>
      <div class="flex items-end gap-2">
        <button type="submit"
          class="flex-1 rounded-md bg-slate-900 px-4 py-2 font-bold text-white hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">
          Filtrer
        </button>
        <a href="index.php"
          class="rounded-md border border-slate-300 px-4 py-2 font-medium hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-orange-300">
          Réinitialiser
        </a>
      </div>
    </form>

    <h2 class="mt-10 text-2xl font-extrabold">Tous nos produits</h2>

    <!-- Liste des produits -->
    <section class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" aria-label="Liste des produits">


        
      <?php   foreach ($produits as $produit): ?>


<article class="flex flex-col overflow-hidden rounded-xl bg-white shadow-md">
  <input type="checkbox" id="details-<?= $produit->id ?>" class="peer hidden">


  <div class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 p-4 peer-checked:flex">
    <div class="max-h-full w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6">
      <label for="details-<?= $produit->id ?>" class="cursor-pointer font-bold">Fermer ✕</label>
      <img src="<?= $produit->image ?>" alt="<?= $produit->nom ?>" class="mt-3 h-56 w-full object-cover">
      <h3 class="mt-3 text-2xl font-extrabold"><?= $produit->nom ?></h3>
      <p class="mt-2 text-slate-600"><?= $produit->description ?></p>
      <p class="mt-2 text-slate-600"><?= $produit->prix?> MAD</p>
      <button type="submit" class="w-full rounded-md bg-orange-500 px-3 py-2 text-sm font-bold text-white">Ajouter au panier</button>
    </div>
  </div>

 
  <img src="<?= $produit->image ?>" alt="<?= $produit->nom ?>" class="h-52 w-full object-cover">
  <div class="flex flex-1 flex-col p-4">
    <p class="text-sm font-semibold text-indigo-600"><?= $produit->categorie_nom ?></p>
    <h3 class="mt-1 text-lg font-bold"><?= $produit->nom ?></h3>

    <div class="mt-2 flex flex-wrap gap-2">
      <?php if ($produit->tags): ?>
        <?php foreach (explode(",", $produit->tags) as $tag): ?>
          <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700"><?= $tag ?></span>
        <?php endforeach ?>
      <?php endif ?>
    </div>

    <p class="mt-4 text-2xl font-extrabold text-orange-600"><?= $produit->prix ?> MAD</p>

    <div class="mt-4 flex gap-2">
      <label for="details-<?= $produit->id ?>" class="flex-1 cursor-pointer rounded-md border-2 border-slate-900 px-3 py-2 text-center text-sm font-bold">Voir les détails</label>
      <form action="ajouter_panier.php" method="post" class="flex-1">
        <input type="hidden" name="id" value="<?= $produit->id ?>">
        <button type="submit" class="w-full rounded-md bg-orange-500 px-3 py-2 text-sm font-bold text-white">Ajouter au panier</button>
      </form>
    </div>
  </div>
</article>
               


        <?php endforeach ?>

            

    </section>

    <!-- Message si aucun résultat (à afficher avec PHP) -->
    <p class="mt-8 hidden rounded-xl border-2 border-dashed border-slate-300 bg-white p-6 text-center text-slate-600">
      Aucun produit ne correspond à votre recherche. Modifiez les filtres ou cliquez sur Réinitialiser.
    </p>

  </main>

  <!-- Avantages -->
  <section class="bg-white">
    <div class="mx-auto grid max-w-6xl gap-4 px-4 py-8 text-center sm:grid-cols-3">
      <p class="font-bold">Livraison rapide<span class="block text-sm font-normal text-slate-500">Partout au Maroc</span></p>
      <p class="font-bold">Paiement à la livraison<span class="block text-sm font-normal text-slate-500">Simple et sécurisé</span></p>
      <p class="font-bold">Retour sous 7 jours<span class="block text-sm font-normal text-slate-500">Satisfait ou remboursé</span></p>
    </div>
  </section>

  <!-- Pied de page -->
  <footer class="bg-slate-900">
    <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-slate-400">
      &copy; 2026 ShopManager. Tous droits réservés.
    </div>
  </footer>

</body>
</html>