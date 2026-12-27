<?php
require __DIR__ . "/./database.php";
require __DIR__ . "/phpsessid.php";
$number_of_apprenant = $pdo->query("SELECT count(*) from apprenants")->fetchColumn();
$number_of_sujets = $pdo->query("SELECT count(*) from sujets")->fetchColumn();
$number_of_presentations = $pdo->query("SELECT count(*) from presentations")->fetchColumn();
$moyen_note_sujet = $pdo->query("SELECT titre, ROUND(AVG(note), 2) AS moyen FROM presentations INNER JOIN sujets ON presentations.sujet_id = sujets.id GROUP BY sujets.id, sujets.titre")->fetchAll();
$moyen_note = $pdo->query("SELECT round(AVG(note),2) from presentations")->fetchColumn();
$top = $pdo->query("SELECT apprenants.id, apprenants.nom, apprenants.prenom, ROUND(AVG(presentations.note), 2) AS moyenne FROM presentations INNER JOIN apprenants ON presentations.apprenant_id = apprenants.id GROUP BY apprenants.id, apprenants.nom, apprenants.prenom ORDER BY moyenne DESC LIMIT 3")->fetchAll();
$presentations_by_cat = $pdo->query("SELECT titre , count(titre) as count from presentations inner join sujets on presentations.sujet_id = sujets.id group by titre;")->fetchAll();
$non_presenter = $pdo->query("SELECT titre , difficulte from sujets left join presentations on presentations.sujet_id = sujets.id where presentations.sujet_id IS NULL;")->fetchAll();
$app_non_presenter = $pdo->query("SELECT nom, prenom,  count(presentations.apprenant_id) as total from apprenants left join presentations on presentations.apprenant_id = apprenants.id where presentations.apprenant_id IS NULL GROUP BY apprenants.id, apprenants.nom, apprenants.prenom ;")->fetchAll();

$arr = [ "facile", "moyen", "Difficule"];
?>
<!-- insert passewords in  fourmateurs table -->
 <?php
 $password1 = "said1234";
 $hash1 = password_hash($password1, PASSWORD_DEFAULT);
 $sql1 = $pdo->prepare("UPDATE formateurs SET password = :password where id = :id");
 $sql1->execute(["password"=> $hash1, "id"=>1]);
 $password2 = "said2299";
 $hash2 = password_hash($password2, PASSWORD_DEFAULT);
 $sql2 = $pdo->prepare("UPDATE formateurs SET password = :password where id = :id");
 $sql2->execute(["password"=> $hash2, "id"=>2]);
 $password3= "said4321";
 $hash3 = password_hash($password3, PASSWORD_DEFAULT);
 $sql3 = $pdo->prepare("UPDATE formateurs SET password = :password where id = :id");
 $sql3->execute(["password"=> $hash3, "id"=>3]);
 ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.php">Statistiques</a>
            <a href="sujets/index.php">Sujets</a>
            <a href="apprenants/index.php">Apprenants</a>
            <a href="presentations/index.php">Présentations</a>
            <a href="/logout.php">Se déconnecter</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?=$number_of_apprenant?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=$number_of_sujets?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=$number_of_presentations?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=$moyen_note?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
            <?php foreach($moyen_note_sujet as $moyen): ?>
            <li><span><?=$moyen["titre"]?></span><strong><?=$moyen["moyen"]?></strong></li>
            <?php endforeach ?>
        </ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
             <?php foreach($top as $t): ?>
            <li><span><?=$t["nom"] . " ". $t["prenom"]?></span><strong><?=$t["moyenne"]?></strong></li>
           
        <?php endforeach ?>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach($presentations_by_cat as $cat): ?>
            <li><span><?=$cat["titre"]?></span><strong><?=$cat["count"]?></strong></li>
            <?php endforeach ?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <?php foreach($non_presenter as $pres): ?>
                <?php if((((int) $pres["difficulte"]) === 1)):?>
                <li><span><?=$pres["titre"]?></span><span  class="text-green-500 text-xl"><?=$arr[(int)$pres["difficulte"] - 1]?></span></li>
                <?php elseif((((int) $pres["difficulte"]) === 2)):?>
                    <li><span><?=$pres["titre"]?></span><span class="text-orange-500 text-xl"><?=$arr[(int)$pres["difficulte"] - 1]?></span></li>
                    <?php else: ?>
                    <li><span><?=$pres["titre"]?></span><span  class="text-red-500 text-xl"><?=$arr[(int)$pres["difficulte"] - 1]?></span></li>
                    <?php endif;?> 
        <?php endforeach ?>
        </ul>
    </section>

    <section class="card">

        <h2>Apprenants sans présentation</h2>

        <ul class="list">
            <?php foreach($app_non_presenter as $app): ?>
            <li><span><?= $app["nom"] . " " . $app["prenom"]?></span><span class="badge badge-red"><?= $app["total"] . " "  ?>présentation</span></li>
        <?php endforeach ?>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
