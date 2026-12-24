

 <?php   
 $pdo= new PDO("mysql:host=localhost;dbname=shopmanager;charset=utf8mb4","root","");


 $sqlst=$pdo->prepare(query: "select *from categories where id=?");
 $id=$_GET["id"];
 $sqlst->execute([$id]);



    $categorie=$sqlst->fetch(mode: PDO ::FETCH_OBJ);

    if (isset($_POST["modifier"])){

       $categorie_name=trim($_POST["nom"] ?? "");
       $categorie_description=trim($_POST["description"] ?? "");

if ($categorie_name !="" && $categorie_description!=""){
    $stmt=$pdo->prepare("UPDATE categories SET nom=?,description=? where id=?");
    $stmt->execute([$categorie_name,$categorie_description,$id]);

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
            <p class="text-2xl font-extrabold text-white">Shop<span class="text-orange-400">Manager</span></p>
            <a href="sealer.php" class="text-xl font-bold tracking-wide text-white"> ->Backoffice</a>
        </div>
    </header>

    <main class="flex items-center justify-center p-4 py-10 gap-20">


    
        <form method="post" class="w-full max-w-md space-y-4 rounded-xl bg-white p-6 shadow-lg">
            <h1 class="text-2xl font-extrabold text-slate-900">Modifier le produit</h1>

             <div>
                
                <input type="hidden" id="nom" name="nom" value="<?=$categorie->id ?>" required
                       class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
            </div>

            <div>
                <label for="nom" class="mb-1 block text-sm font-semibold">Nom</label>
                <input type="text" id="nom" name="nom" value="<?=$categorie->nom ?>" required
                       class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
            </div>

            <div>
                <label for="description" class="mb-1 block text-sm font-semibold">Description</label>
                <input id="description" name="description" value="<?= $categorie->description ?>" rows="4"
                          class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
            </div>

            <button type="submit" name="modifier" class="w-full rounded-md bg-orange-500 px-4 py-2 font-bold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">
                Modifier
            </button>
        </form>




    </main>

</body>
</html>





