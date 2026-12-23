<?php
require __DIR__ . "/../database.php";
$sujets = $pdo->query("
    SELECT sujets.*, formateurs.nom_prenom AS formateur
    FROM sujets
    INNER JOIN formateurs
    ON sujets.formateur_id = formateurs.id
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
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
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
<div class="alert alert-success">Le sujet a bien été enregistré.</div>

<!-- Message d'erreur -->
<div class="alert alert-error">Ce sujet a déjà été présenté : il ne peut pas être supprimé.</div>

<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
          <?php $arr = [ "facile", "moyen", "Difficule"];?>
            <?php foreach($sujets as $sujet): ?>
            <tr>
                <td><?= $sujet["titre"] ?></td>
                <td><span class="badge"><?= $sujet["categorie"] ?></span></td>
                <td><span class="badge badge-green"><?= $arr[$sujet["difficulte"] - 1] ?></span></td>
                <td><?=htmlspecialchars($sujet["formateur"])?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=1">Modifier</a>
                    <form method="post" action="#">
                        <input type="hidden" name="id" value="1">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
                
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?= $sujet["id"]?>">Modifier</a>
                    <form method="post" action="#">
                        <input type="hidden" name="id" value= "<?= $sujet["id"] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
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