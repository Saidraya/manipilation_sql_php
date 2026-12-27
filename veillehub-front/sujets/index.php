<?php

require __DIR__ . "/../database.php";
require __DIR__ . "/../phpsessid.php";
//  delete
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["delet"])){
    $id =  (int) $_POST['id'];
    try {
    $sql= $pdo->prepare("DELETE FROM sujets WHERE id = :id");
    $stmt =$sql->execute(["id"=>$id]); 
    header('location: index.php');
    exit;
    }
    catch(PDOException $e){
        if($e->getCode() === "23000"){
            $message = "Ce sujet a déjà été présenté : il ne peut pas être supprimé.";   
        }
        else{
            $message = "Une erreur est survenue lors de la suppression.";
        }
    }
    // display sujets
    
}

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
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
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
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

Message de succès
<!-- <div class="alert alert-success">Le sujet a bien été enregistré.</div> -->

<!-- Message d'erreur -->
<div class="alert alert-error"><?= htmlspecialchars($message) ?></div>

<!-- Tableau des sujets -->
 <!-- <?php if (!empty($message)): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($message) ?>
    </p>
<?php endif; ?> -->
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
                <?php if((((int) $sujet["difficulte"]) === 1)):?>
               <td><span class="text-green-500 text-xl"><?= $arr[$sujet["difficulte"] - 1] ?></span></td>
                <?php elseif((((int) $sujet["difficulte"]) === 2)):?>
                    <td><span class="text-orange-500 text-xl"><?= $arr[$sujet["difficulte"] - 1] ?></span></td>
                    <?php else: ?>
                   <td><span class="text-red-500 text-xl"><?= $arr[$sujet["difficulte"] - 1] ?></span></td>
                    <?php endif;?> 
                <td><?=htmlspecialchars($sujet["formateur"])?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?=$sujet['id']?>">Modifier</a>
                    <form method="post" action="index.php">
                        <input type="hidden" name="id" value="<?=$sujet["id"]?>">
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