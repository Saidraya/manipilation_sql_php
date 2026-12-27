<?php
require __DIR__ . "/../phpsessid.php";
require __DIR__ . "/../database.php";
$id = $_GET["id"];
$arr_error = [];
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $note = $_POST['note'];
    $feedback  = $_POST['feedback'];
    if ($note === "") {
    $arr_error["note"] = "La note est obligatoire.";
} elseif (!is_numeric($note) || $note < 0 || $note > 20) {
    $arr_error["note"] = "La note doit être un nombre entre 0 et 20.";
}
    if(empty($feedback)) {
        $feedback = "aucun feedback";
    }
if(empty($arr_error)){
    $sql = $pdo->prepare("UPDATE presentations SET note = :note, feedback = :feedback WHERE presentations.id = :id;");
    $sql->execute(["note" => $note, "feedback"=>$feedback ,"id"=>$id]);
    header("Location: index.php");
    exit;
}
}
$presentations = $pdo->query("SELECT presentations.*, apprenants.nom, apprenants.prenom, sujets.titre FROM presentations INNER JOIN apprenants ON presentations.apprenant_id = apprenants.id INNER JOIN sujets ON presentations.sujet_id = sujets.id where presentations.id = $id ;")->fetch();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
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
        <h1>Noter une présentation</h1>
        <p class="subtitle">Saisir la note sur 20 et un feedback pour l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->


<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="edit.php?id=<?= $id ?>" novalidate>

        <div class="form-row">
            <div>
                <label>Apprenant</label>
                <div class="readonly"><?=$presentations["nom"] . " " . $presentations["prenom"]?></div>
            </div>
            <div>
                <label>Sujet</label>
                <div class="readonly"><?=$presentations["titre"]?></div>
            </div>
        </div>

        <div>
            <label>Date</label>
            <div class="readonly"><?=$presentations["date_presentation"]?></div>
        </div>

        <div>
            <label for="note">Note <span class="hint">(sur 20)</span></label>
            <input type="number" id="note" name="note" value="<?=$presentations["note"]?>" min="0" max="20" step="0.5" placeholder="Ex. 15.5">
        </div>
          <?php if (isset($arr_error["note"])): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($arr_error["note"]) ?>
    </p>
<?php endif; ?>

        <div>
            <label for="feedback">Feedback</label>
            <textarea id="feedback" name="feedback"><?= htmlspecialchars($presentations["feedback"] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer la note</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
