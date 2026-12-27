<?php
require __DIR__ . "/../phpsessid.php";
$id = $_GET["id"];
require __DIR__ . "/../database.php";
$arr_error = [];
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = $_POST['titre'];
    $categorie  = $_POST['categorie'];
    $difficulte  = $_POST['difficulte'];
    $description  = $_POST['description'];
    $formateur_id = !empty($_POST["formateur_id"])
    ? $_POST["formateur_id"] : null;
    if (empty($name)) {
    $arr_error["titre"]  = "Le titre est obligatoire.";
    }
    if(empty($categorie)) {
   $arr_error["categorie"]  = "Veuillez sélectionner une catégorie.";
    }
    if (empty($formateur_id)) {
    $arr_error["formateur_id"] = "Veuillez sélectionner un formateur.";}
    if (empty($difficulte)) {
    $arr_error["difficulte"] = "La difficulté est obligatoire.";}
if(empty($arr_error)){
    $sql = $pdo->prepare("UPDATE sujets SET titre = :titre, categorie = :cat, difficulte = :dif, description = :description, formateur_id = :prof_id WHERE sujets.id = :id;");
    $sql->execute(["titre" => $name, "cat"=>$categorie , "dif"=>$difficulte , "description"=>$description, "prof_id"=> $formateur_id, "id"=>$id]);
    header("Location: index.php");
    exit;
}
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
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
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>La difficulté doit être 1, 2 ou 3.</li>
    </ul>
</div>
<!-- Formulaire -->
 <?php
 $sql = $pdo->prepare("SELECT * FROM sujets WHERE sujets.id = :id");
 $sql->execute(["id"=>$id]);
$sujets = $sql->fetch();
// for ceep edit info when input be invalid
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($arr_error)) {
    $sujets['titre'] = $name;
    $sujets['categorie'] = $categorie;
    $sujets['difficulte'] = $difficulte;
    $sujets['description'] = $description;
    $sujets['formateur_id'] = $formateur_id;
}

$c = $pdo->query("SELECT DISTINCT categorie FROM sujets");
$categories = $c->fetchAll();
?>
<section class="card">
    <form class="form" method="post" action="edit.php?id=<?= $id ?>" novalidate>
        <input type="hidden" name="id" value="<?=$sujets["id"]?>">
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($sujets['titre'])?>">
            <?php if(isset($arr_error["titre"])):?>
                <p class="text-red-500"> <?= htmlspecialchars($arr_error["titre"]) ?></p>
                <?php endif;?>
        </div>
        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                <?php foreach ($categories as $cat): ?>
    <option value="<?= htmlspecialchars($cat['categorie']) ?>"
        <?= $sujets['categorie'] === $cat['categorie'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($cat['categorie']) ?>
    </option>
<?php endforeach; ?>
                </select>
                  <?php if (isset($arr_error["categorie"])): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($arr_error["categorie"]) ?>
    </p>
<?php endif; ?>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                         <option value="1" <?= $sujets['difficulte'] == 1 ? 'selected' : '' ?>>1 · Facile</option>
                         <option value="2" <?= $sujets['difficulte'] == 2 ? 'selected' : '' ?>>2 · Moyen</option>
                         <option value="3" <?= $sujets['difficulte'] == 3 ? 'selected' : '' ?>>3 · Difficile</option>
                        </select>
                  <?php if (isset($arr_error["difficulte"])): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($arr_error["difficulte"]) ?>
    </p>
<?php endif; ?>
            </div>
        </div>
        <div>
            <?php $formatuers = $pdo->query("SELECT formateurs.id, nom_prenom FROM formateurs")->fetchAll(); ?>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">formatuer inconnu</option>
                 <?php foreach ($formatuers as $formatuer): ?>
                    <option value="<?= $formatuer['id'] ?>"
        <?= $sujets['formateur_id'] == $formatuer['id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($formatuer['nom_prenom']) ?>
    </option>
<?php endforeach; ?>
            </select>
             <?php if (isset($arr_error["formateur_id"])): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($arr_error["formateur_id"]) ?>
    </p>
<?php endif;?>
        </div>
        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"><?= htmlspecialchars($sujets["description"] ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>
</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>