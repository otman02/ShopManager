


<?php

 $pdo= new PDO("mysql:host=localhost;dbname=shopmanager;charset=utf8mb4","root","");


 $sqlst=$pdo->prepare(query: "select *from tages where id=?");
 $id=$_GET["id"];
 $sqlst->execute([$id]);


$tage=$sqlst->fetch(mode: PDO ::FETCH_OBJ);

if (isset($_POST["modifier"])){

       $tage_name=trim($_POST["nom"] ?? "");

       if ($tage_name!=""){

           $stmt=$pdo->prepare("UPDATE tages SET nom=? where id=?");
               $stmt->execute([$tage_name,$id]);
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
    <title>Modifier le tag - ShopManager</title>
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
        <form method="POST" class="w-full max-w-md space-y-4 rounded-xl bg-white p-6 shadow-lg">
            <h1 class="text-2xl font-extrabold text-slate-900">Modifier le tag</h1>

            <input type="hidden" name="id" value="<?= $tage->id ?>">

            <div>
                <label for="nom" class="mb-1 block text-sm font-semibold">Nom de tage</label>
                <input type="text" id="nom" name="nom" required  value="<?= $tage->nom ?>"
                       class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-300">
                <p class="mt-1 hidden text-sm text-red-600">Le nom doit contenir au moins 2 caractères.</p>
            </div>

            <div class="flex gap-2">
                <button type="submit" name="modifier" class="flex-1 rounded-md bg-orange-500 px-4 py-2 font-bold text-white hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:ring-offset-2">
                    Modifier
                </button>
            </div>
        </form>
    </main>

</body>
</html>