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




<?php
$pdo= new PDO("mysql:host=localhost;dbname=shopmanager;charset=utf8mb4","root","");


 $sqlst=$pdo->prepare(query: "SELECT *FROM produits where id=?");
$id= $_GET["id"];

 $sqlst->execute([$id]);
      $produit=$sqlst->fetch(mode: PDO ::FETCH_OBJ);

$tages = $pdo->query("SELECT * FROM tages")->fetchAll(PDO::FETCH_OBJ);

$req = $pdo->prepare("SELECT id_tage FROM tage_produit WHERE id_produit=?");
$req->execute([$id]);
$mesTags = $req->fetchAll(PDO::FETCH_COLUMN);
      
    if (isset($_POST["modifierp"])){
$image= $produit->image;
if($_FILES["image"]["error"]==0){
      $extension= strtolower(pathinfo($_FILES["image"]["name"] ?? "", PATHINFO_EXTENSION));
    if (!in_array($extension,["jpg", "jpeg","png", "webp","jfif"])) {
    die("choisissez une image valide ");
}
    $image = "images/" .uniqid() . "." . $extension;

if (!move_uploaded_file($_FILES["image"]["tmp_name"],$image)){
    die("echez de l'envoi de l'image");
}}

       $p_name=trim($_POST["nom"] ?? "");
       $p_prix=trim($_POST["prix"] ?? "");
       $p_quantite=trim($_POST["quantite"] ?? "");
       $p_categorie=$_POST["categorie_id"] ?? "";
     
       $p_description=trim($_POST["description"] ?? "");


   
       echo $p_categorie;

if ($p_name !="" && $p_description!="" && $p_prix!="" && $p_quantite!=""){
    $stmt=$pdo->prepare("UPDATE produits SET nom=?,description=?,prix=? ,quantite=? ,categorie_id=?, image=? where id=?");
    $stmt->execute([$p_name,$p_description,$p_prix,$p_quantite,$p_categorie, $image,$id]);



}
header("location: sealer.php");
exit;
     

}


?>







<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le produit - ShopManager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    <!-- En-tête -->
    <header class="bg-slate-900 shadow-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="backoffice.html" class="text-2xl font-extrabold text-white">Shop<span class="text-orange-400">Manager</span></a>
            <p class="text-xs uppercase tracking-wide text-slate-400">Backoffice</p>
        </div>
    </header>

    <main class="flex items-center justify-center p-4 py-10">
        <form method="POST" enctype="multipart/form-data" class="w-full max-w-2xl rounded-xl bg-white p-6 shadow-lg">
            <h1 class="text-2xl font-extrabold text-slate-900">Modifier le produit</h1>

            <input type="hidden" name="id" value="<?= $produit->id ?>">

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="nom" class="mb-1 block text-sm font-semibold">Nom du produit</label>
                    <input type="text" id="nom" name="nom" required minlength="3" maxlength="100" value="<?= htmlspecialchars($produit->nom) ?>"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
                    <p class="mt-1 hidden text-sm text-red-600">Le nom doit contenir au moins 3 caractères.</p>
                </div>

                <div>
                    <label for="prix" class="mb-1 block text-sm font-semibold">Prix (MAD)</label>
                    <input type="number" id="prix" name="prix" step="0.01" min="0" required value="<?= $produit->prix ?>"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
                    <p class="mt-1 hidden text-sm text-red-600">Le prix doit être un nombre positif.</p>
                </div>

                <div>
                    <label for="quantite" class="mb-1 block text-sm font-semibold">Quantité en stock (pièces)</label>
                    <input type="number" id="quantite" name="quantite" step="1" min="0" required value="<?= $produit->quantite ?>"
                           class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
                    <p class="mt-1 hidden text-sm text-red-600">La quantité doit être un nombre entier positif.</p>
                </div>

                <div>
                    <label for="categorie" class="mb-1 block text-sm font-semibold">Catégorie</label>
                    <select id="categorie" name="categorie_id" required
                            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
                      <?php foreach($categories as $categorie): ?>
                     <option value="<?= $categorie->id ?>"><?= $categorie->nom ?></option>
                      <?php endforeach ?>
                    </select>
                    <p class="mt-1 hidden text-sm text-red-600">Choisissez une catégorie.</p>
                </div>

                <div class="sm:col-span-2">
                    <label for="image" class="mb-1 block text-sm font-semibold">Image</label>
                    <img src="<?= $produit->image ?>" alt="<?= $produit->nom ?>" class="w-30 h-40 rounded-xl">
                    <input type="file" id="image" name="image" accept="image/*" value="<?= $produit->image ?>"
                           class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-slate-900 file:px-3 file:py-1 file:text-white">
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="mb-1 block text-sm font-semibold">Description</label>
                    <textarea id="description" name="description" rows="4" required
                              class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300"> <?=  htmlspecialchars($produit->description ?? "") ?></textarea>
                </div>

                <fieldset class="sm:col-span-2">
                    <legend class="mb-1 text-sm font-semibold">Tags</legend>
                    <div class="flex flex-wrap gap-4">
                        <?php foreach ($tages as $tage): ?>
                        <label class="inline-flex items-center gap-2 text-sm">
                          <input type="checkbox" name="tags[]" value="<?= $tage->id ?>" <?= in_array($tage->id, $mesTags) ? 'checked' : '' ?>>
                             <?= $tage->nom ?>
                         </label>
                        <?php endforeach ?>
                    </div>
                </fieldset>
            </div>

            <button type="submit" name="modifierp" class="mt-6 w-full rounded-md bg-orange-500 px-4 py-2 font-bold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">
                Modifier
            </button>
        </form>
    </main>

</body>
</html>