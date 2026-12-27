<?php
require __DIR__ . "/../phpsessid.php";
require __DIR__ . "/../database.php";
$msg = "";
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["delet"])){
    $id =  (int) $_POST['id'];
    // try {
    $sql= $pdo->prepare("DELETE FROM apprenants WHERE id = :id");
    $stmt =$sql->execute(["id"=>$id]); 
    $_SESSION["msg"] = "apprenant deleted succesfully.";
    header('location: index.php');
    exit;
    // }
    // catch(PDOException $e){
    //     if($e->getCode() === "23000"){
    //         $message = "Ce sujet a déjà été présenté : il ne peut pas être supprimé.";   
    //     }
    //     else{
    //         $message = "Une erreur est survenue lors de la suppression.";
    //     }
    // }
    // display sujets
    
}
$apprenants = $pdo->query("SELECT * from apprenants")->fetchAll();?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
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
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>
<!-- Message de succès -->
 <?php if(isset($_SESSION["msg"])):?>
<div class="alert alert-success" class="text-green-500" >
        <?=htmlspecialchars($_SESSION["msg"])?>
    </div>
    <?php unset($_SESSION["msg"]);?>
    <?php endif ?>
</div>
<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
                <?php foreach($apprenants as $apprenant):?>
                    <tr>
                <td><?=$apprenant["nom"]?></td>
                <td><?=$apprenant["prenom"]?></td>
                <td><?=$apprenant["email"]?></td>
                <td><span class="badge"><?=$apprenant["classe"]?></span></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../apprenants/edit.php?id=<?=$apprenant["id"]?>">Modifier</a>
                    <form method="post" action="index.php">
                        <input type="hidden" name="id" value="<?=$apprenant["id"]?>">
                        <button class="btn btn-danger btn-sm" type="submit" name="delet">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
