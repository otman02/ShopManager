<?php
$host="localhost";
$user="root";
$password="";
$dbname="shopmanager";

try{
$sdn="mysql:host=".$host.";dbname=".$dbname;

$pdo = new PDO ($sdn,$user,$password);

$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_OBJ);

$stmt=$pdo->query("SELECT p.*, c.nom AS categorie_nom,
           GROUP_CONCAT(t.nom SEPARATOR ',') AS tags
    FROM produits p
    LEFT JOIN categories c ON c.id = p.categorie_id
    LEFT JOIN tage_produit tp ON tp.id_produit = p.id
    LEFT JOIN tages t ON t.id = tp.id_tage
    GROUP BY p.id, c.nom
    
    ");

$produits=$stmt->fetchAll();

$stmt2=$pdo->query("SELECT *FROM categories");
$categories=$stmt2->fetchAll();

$stmt3=$pdo->query("SELECT *FROM tages");
$tages=$stmt3->fetchAll();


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
  <title>ShopManager - Backoffice</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

  <div class="flex min-h-screen flex-col md:flex-row">

    <!-- Menu latéral -->
    <aside class="bg-slate-900 text-slate-200 md:w-60 md:shrink-0">
      <div class="flex items-center justify-between px-4 py-4 md:block">
        <a href="sealer.php" class="text-xl font-extrabold text-white">Shop<span class="text-orange-400">Manager</span></a>
        <p class="hidden text-xs uppercase tracking-wide text-slate-400 md:mt-1 md:block">Backoffice</p>
      </div>
      <nav class="flex gap-1 overflow-x-auto px-2 pb-3 text-sm font-semibold md:flex-col md:px-3 md:pb-0">
        <a href="#tableau-de-bord" class="whitespace-nowrap rounded-md px-3 py-2 hover:bg-slate-800 hover:text-orange-400">Tableau de bord</a>
        <a href="#produits" class="whitespace-nowrap rounded-md px-3 py-2 hover:bg-slate-800 hover:text-orange-400">Produits</a>
        <a href="#categories" class="whitespace-nowrap rounded-md px-3 py-2 hover:bg-slate-800 hover:text-orange-400">Catégories</a>
        <a href="#tags" class="whitespace-nowrap rounded-md px-3 py-2 hover:bg-slate-800 hover:text-orange-400">Tags</a>
        <a href="bayer.php" class="whitespace-nowrap rounded-md px-3 py-2 text-orange-400 hover:bg-slate-800 md:mt-6">Voir la boutique &rarr;</a>
      </nav>
    </aside>

    <!-- Contenu -->
    <main class="flex-1 px-4 py-6 md:px-8 h-screen overflow-y-auto">

      <!-- Messages de validation (à afficher avec PHP) -->
      <div class="hidden rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" role="status">
        Le produit a été enregistré avec succès.
      </div>
      <div class="mb-6 hidden rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800" role="alert">
        Le formulaire contient des erreurs. Corrigez les champs indiqués.
      </div>

      <!-- Tableau de bord -->
      <section id="tableau-de-bord">
        <h1 class="text-2xl font-extrabold sm:text-3xl">Tableau de bord</h1>
        <p class="mt-1 text-slate-600">Gérez le catalogue : produits, catégories et tags.</p>
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
          <div class="rounded-xl bg-white p-5 shadow">
            <p class="text-sm font-semibold text-slate-500">Produits</p>
            <p class="mt-1 text-3xl font-extrabold text-orange-600"><?= count($produits) ?></p>
          </div>
          <div class="rounded-xl bg-white p-5 shadow">
            <p class="text-sm font-semibold text-slate-500">Catégories</p>
            <p class="mt-1 text-3xl font-extrabold text-indigo-600"><?= count($categories) ?></p>
          </div>
          <div class="rounded-xl bg-white p-5 shadow">
            <p class="text-sm font-semibold text-slate-500">Tags</p>
            <p class="mt-1 text-3xl font-extrabold text-slate-900"><?= count($tages) ?></p>
          </div>
        </div>
      </section>

      <!-- Produits -->
      <section id="produits" class="mt-12 scroll-mt-4">
        <h2 class="text-2xl font-extrabold">Produits</h2>

        <!-- Formulaire produit -->
        <form action="ajouter-P.php" method="post" enctype="multipart/form-data" class="mt-4 rounded-xl bg-white p-5 shadow">
          <h3 class="text-lg font-bold">Ajouter / modifier un produit</h3>
          <input type="hidden" name="id" value="">
          <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
              <label for="p-nom" class="mb-1 block text-sm font-semibold">Nom du produit</label>
              <input id="p-nom" name="nom" type="text"  
                class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
              <p class="mt-1 hidden text-sm text-red-600">Le nom doit contenir au moins 3 caractères.</p>
            </div>
            <div>
              <label for="p-prix" class="mb-1 block text-sm font-semibold">Prix (MAD)</label>
              <input id="p-prix" name="prix" type="number" step="0.01" min="0" 
                class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
              <p class="mt-1 hidden text-sm text-red-600">Le prix doit être un nombre positif.</p>
            </div>
            <div>
              <label for="p-quantite" class="mb-1 block text-sm font-semibold">Quantité en stock (pièces)</label>
              <input id="p-quantite" name="quantite" type="number" step="1" min="0" 
                class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
              <p class="mt-1 hidden text-sm text-red-600">La quantité doit être un nombre entier positif.</p>
            </div>
            <div>
              <label for="p-categorie" class="mb-1 block text-sm font-semibold">Catégorie</label>
              <select id="p-categorie" name="categorie" 
                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
           <?php foreach($categories as $categorie): ?>
            <option value="<?= $categorie->id ?>"><?= $categorie->nom ?></option>
            <?php endforeach ?>
              </select>
              <p class="mt-1 hidden text-sm text-red-600">Choisissez une catégorie.</p>
            </div>
            <div>
              <label for="p-image" class="mb-1 block text-sm font-semibold">Image</label>
              <input id="p-image" name="image" type="file" accept="image/*"
                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-slate-900 file:px-3 file:py-1 file:text-white">
            </div>
            <div class="sm:col-span-2">
              <label for="p-description" class="mb-1 block text-sm font-semibold">Description</label>
              <textarea id="p-description" name="description" rows="3" 
                class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300"></textarea>
            </div>
            <fieldset class="sm:col-span-2">
              <legend class="mb-1 text-sm font-semibold">Tags</legend>
              <div class="flex flex-wrap gap-4">

                 <?php foreach($tages as $tage): ?>
               
                       <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="tags[]" value="<?= $tage->id ?>" class="h-4 w-4 accent-orange-500"> <?= $tage->nom ?></label>

              <?php endforeach ?>
                
              </div>
            </fieldset>
          </div>
          <div class="mt-5 flex gap-2">
            <button type="submit" class="rounded-md bg-orange-500 px-5 py-2 font-bold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">Enregistrer</button>
            <button type="reset" class="rounded-md border border-slate-300 px-5 py-2 font-medium hover:bg-slate-100">Annuler</button>
          </div>
        </form>

        <!-- Liste des produits -->
        <div class="mt-6 overflow-x-auto rounded-xl bg-white shadow">
          <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="bg-slate-900 text-white">
              <tr>
                <th class="px-4 py-3 font-semibold">Image</th>
                <th class="px-4 py-3 font-semibold">Nom</th>
                <th class="px-4 py-3 font-semibold">Catégorie</th>
                <th class="px-4 py-3 font-semibold">Tags</th>
                <th class="px-4 py-3 font-semibold">Prix</th>
                <th class="px-4 py-3 font-semibold">Quantité</th>
                <th class="px-4 py-3 text-right font-semibold">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">



            <?php foreach($produits as $produit): ?>
                <tr>
                <td class="px-4 py-3"><img src="<?= $produit->image ?>" alt="<?= $produit->nom ?>" class="h-12 w-16 rounded bg-slate-200 object-cover"></td>
                <td class="px-4 py-3 font-semibold"><?= $produit->nom?></td>
                <td class="px-4 py-3"><?= $produit->categorie_nom ?></td>
                <td class="px-4 py-3">
                  <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700">Populaire</span>
                  <?php if ($produit->tags):?>
                  <?php foreach (explode(",", $produit->tags) as $tage):?>
                  <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700"><?= $tage ?></span>
                  <?php endforeach ?>
                  <?php endif ?>
                </td>
                <td class="px-4 py-3 font-bold text-orange-600"><?= $produit->prix ?>MAD</td>
                <td class="px-4 py-3 font-semibold"><?= $produit->quantite ?> pièces</td>
                <td class="px-4 py-3">
                  <div class="flex justify-end gap-2">
                    <a href="produit_modifier.php?id=<?= $produit->id ?>" class="rounded-md border-2 border-slate-900 px-3 py-1 text-xs font-bold hover:bg-slate-900 hover:text-white">Modifier</a>
                    <form action="produit_supprimer.php" method="post">
                      <input type="hidden" name="id" value="<?= $produit->id ?>">
                      <button type="submit" class="rounded-md bg-red-600 px-3 py-1 text-xs font-bold text-white hover:bg-red-700">Supprimer</button>
                    </form>
                  </div>
                </td>
              </tr>

              <?php endforeach ?>


              
            
            
            </tbody>
          </table>
        </div>
      </section>

      <!-- Catégories -->
      <section id="categories" class="mt-12 scroll-mt-4">
        <h2 class="text-2xl font-extrabold">Catégories</h2>
        <div class="mt-4 grid gap-6 lg:grid-cols-3">

          <form action="ajouter-C.php" method="post" class="h-fit rounded-xl bg-white p-5 shadow">
          
            <h3 class="text-lg font-bold">Ajouter / modifier</h3>
            <input type="hidden" name="id" value="">
            <label for="c-nom" class="mb-1 mt-4 block text-sm font-semibold">Nom de la catégorie</label>
            <input id="c-nom" name="nom" type="text" required minlength="2" maxlength="50"
              class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
            <p class="mt-1 hidden text-sm text-red-600">Le nom doit contenir au moins 2 caractères.</p>
            <label for="c-description" class="mb-1 mt-4 block text-sm font-semibold">Description</label>
            <textarea id="c-description" name="description" rows="3" required
             class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300"></textarea>

            <button type="submit" class="mt-4 w-full rounded-md bg-orange-500 px-4 py-2 font-bold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">Enregistrer</button>
          </form>

          <div class="overflow-x-auto rounded-xl bg-white shadow lg:col-span-2">
            <table class="w-full min-w-[420px] text-left text-sm">
              <thead class="bg-slate-900 text-white">
                <tr>
                  <th class="px-4 py-3 font-semibold">#</th>
                  <th class="px-4 py-3 font-semibold">Nom</th>
                  <th class="px-4 py-3 text-right font-semibold">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200">


               <?php foreach($categories as $categorie): ?>

                <tr>
                  <td class="px-4 py-3"><?= $categorie->id ?></td>
                  <td class="px-4 py-3 font-semibold"><?= $categorie->nom ?></td>
                  <td class="px-4 py-3">
                    <div class="flex justify-end gap-2">
                      <a href="modifierback-C.php?id=<?= $categorie->id ?>" class="rounded-md border-2 border-slate-900 px-3 py-1 text-xs font-bold hover:bg-slate-900 hover:text-white">Modifier</a>
                      <form action="suprimer.php" method="post" onsubmit="return confirm('tu es sure')">
                        <input type="hidden" name="type" value="categorie">
                        <input type="hidden" name="id" value="<?= $categorie->id ?>">
                        <button type="submit" class="rounded-md bg-red-600 px-3 py-1 text-xs font-bold text-white hover:bg-red-700">Supprimer</button></form>
                    </div>
                  </td>
                </tr>
               

              <?php endforeach ?>



              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Tags -->
      <section id="tags" class="mb-8 mt-12 scroll-mt-4">
        <h2 class="text-2xl font-extrabold">Tags</h2>
        <div class="mt-4 grid gap-6 lg:grid-cols-3">

          <form action="ajoute-T.php" method="post" class="h-fit rounded-xl bg-white p-5 shadow">
          
            <h3 class="text-lg font-bold">Ajouter / modifier</h3>
            <input type="hidden" name="id" value="">
            <label for="t-nom" class="mb-1 mt-4 block text-sm font-semibold">Nom du tag</label>
            <input id="t-nom" name="nom" type="text" required minlength="2" maxlength="30"
              class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
            <p class="mt-1 hidden text-sm text-red-600">Le nom doit contenir au moins 2 caractères.</p>
            <button type="submit" class="mt-4 w-full rounded-md bg-orange-500 px-4 py-2 font-bold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">Enregistrer</button>
          </form>

          <div class="overflow-x-auto rounded-xl bg-white shadow lg:col-span-2">
            <table class="w-full min-w-[420px] text-left text-sm">
              <thead class="bg-slate-900 text-white">
                <tr>
                  <th class="px-4 py-3 font-semibold">#</th>
                  <th class="px-4 py-3 font-semibold">Nom</th>
                  <th class="px-4 py-3 text-right font-semibold">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-200">


                <?php foreach($tages as $tage): ?>

                   <tr>
                  <td class="px-4 py-3"><?= $tage->id ?></td>
                  <td class="px-4 py-3 font-semibold"><?= $tage->nom ?></td>
                  <td class="px-4 py-3">
                    <div class="flex justify-end gap-2">
                      <a href="modifierback-T.php?id=<?= $tage->id ?>" class="rounded-md border-2 border-slate-900 px-3 py-1 text-xs font-bold hover:bg-slate-900 hover:text-white">Modifier</a>
                      <form action="suprimer.php" method="post" onsubmit="return confirm('tu es sure')">
                          <input type="hidden" name="type" value="tag">
                          <input type="hidden" name="id" value="<?= $tage->id ?>">
                          <button type="submit" class="rounded-md bg-red-600 px-3 py-1 text-xs font-bold text-white hover:bg-red-700">Supprimer</button>
                        </form>
                    </div>
                  </td>
                </tr>
               

              <?php endforeach ?>
               
              </tbody>
            </table>
          </div>
        </div>
      </section>

    </main>
  </div>

</body>
</html>