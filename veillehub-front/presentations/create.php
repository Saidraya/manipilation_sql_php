<?php 
require __DIR__ . "/../phpsessid.php";
require __DIR__ . "/../database.php";
$arr_error = [];
if($_SERVER["REQUEST_METHOD"] === "POST" ){
        $apprenant_id = $_POST["apprenant_id"];
    $sujet_id = $_POST["sujet_id"];
    $date_presentation = $_POST["date_presentation"];
    if(empty($apprenant_id)){
   $arr_error["apprenant_id"]  = "select apprenant please";
   }
    if (empty($sujet_id)){
    $arr_error["sujet_id"] = "select sujet please";}
    if (empty($date_presentation)) {
    $arr_error["date_presentation"] = "Veuillez choisir une date.";
}
if(empty($arr_error)){
    
   try {
    $sql = $pdo->prepare("
        INSERT INTO presentations
        (apprenant_id, sujet_id, date_presentation)
        VALUES (:apprenant_id, :sujet_id, :date_presentation)
    ");
    $sql->execute([
        "apprenant_id" => $apprenant_id,
        "sujet_id" => $sujet_id,
        "date_presentation" => $date_presentation
    ]);
    header("Location: index.php");
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        $arr_error["duplicate"] = "Cet apprenant a déjà présenté ce sujet.";
    } else {
        $arr_error["general"] = "Une erreur est survenue.";
    }
}
}
}
$sujets = $pdo->query("SELECT * FROM sujets;")->fetchAll();
$apprenants = $pdo->query("SELECT * FROM apprenants;")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planifier une présentation · VeilleHub</title>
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
        <h1>Planifier une présentation</h1>
        <p class="subtitle">Choisir un apprenant, un sujet et une date.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<?php if (isset($arr_error["duplicate"])): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($arr_error["duplicate"]) ?>
    </div>
<?php endif; ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="create.php" novalidate>
        <div class="form-row">
            <div>
                <label for="apprenant_id">Apprenant</label>
                <select id="apprenant_id" name="apprenant_id">
                    <option value="">apprenants inconnu</option>
                    <?php foreach($apprenants as $app):?>
                    <option value="<?= $app["id"]?>"><?= $app["nom"] . " " . $app["prenom"]?></option>
                    <?php endforeach;?>
                </select>
                <?php if (isset($arr_error["apprenant_id"])): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($arr_error["apprenant_id"]) ?>
    </p>
<?php endif; ?>
            </div>
            <div>
                <label for="sujet_id">Sujet</label>
                <select id="sujet_id" name="sujet_id">
                    <option value="">Choisir un sujet</option>
                    <?php foreach($sujets as $sujet):?>
                    <option value="<?= $sujet["id"]?>"><?= htmlspecialchars($sujet["titre"])?></option>
                    <?php endforeach;?>
                </select>
                <?php if (isset($arr_error["sujet_id"])): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($arr_error["sujet_id"]) ?>
    </p>
<?php endif; ?>
            </div>
        </div>

        <div>
            <label for="date_presentation">Date de la présentation</label>
            <input type="date" id="date_presentation" name="date_presentation" value="">
        </div>
        <?php if (isset($arr_error["date_presentation"])): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($arr_error["date_presentation"]) ?>
    </p>
<?php endif; ?>

        <div class="form-actions">
            <button class="btn" type="submit">Planifier</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>
</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
