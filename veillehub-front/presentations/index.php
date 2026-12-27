<?php

require __DIR__ . "/../database.php";
require __DIR__ . "/../phpsessid.php";
$msg = "";
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["delet"])){
    $id =  (int) $_POST['id'];
    // try {
    $sql= $pdo->prepare("DELETE FROM presentations WHERE id = :id");
    $stmt =$sql->execute(["id"=>$id]); 
    $_SESSION["msg"] = "apprenant deleted succesfully.";
    header('location: index.php');
    exit;
}
$presentations = $pdo->query("SELECT presentations.*, apprenants.nom, apprenants.prenom, sujets.titre FROM presentations INNER JOIN apprenants ON presentations.apprenant_id = apprenants.id INNER JOIN sujets ON presentations.sujet_id = sujets.id;");

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
            <a href="/logout.php">Se déconnecter</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
 <?php if(isset($_SESSION["msg"])):?>
<div class="alert alert-success" class="text-green-500" >
        <?=htmlspecialchars($_SESSION["msg"])?>
    </div>
    <?php unset($_SESSION["msg"]);?>
    <?php endif ?>
<!-- <div class="alert alert-success">La présentation a bien été enregistrée.</div> -->

<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($presentations as $app):?>
            <tr>
                <td><?= $app["date_presentation"]?></td>
                <td><?= $app["prenom"] . " " . $app["nom"]?></td>
                <td><?= $app["titre"]?></td>
                <td><span class="badge badge-green"><?= $app["note"]?></span></td>
                <td><?= $app["feedback"]?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?=$app["id"]?>">Noter</a>
                    <form method="post" action="index.php">
                        <input type="hidden" name="id" value="<?= $app["id"]?>">
                        <button class="btn btn-danger btn-sm" type="submit" name="delet">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
