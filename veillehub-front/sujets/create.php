<?php 
require __DIR__ . "/../phpsessid.php";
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
    $sql = $pdo->prepare("INSERT INTO sujets(titre, categorie, difficulte, description, formateur_id)VALUES(:titre, :categorie, :difficulte, :description, :formateur_id)");
    $sql->execute(["titre" => $name, "categorie"=>$categorie , "difficulte"=>$difficulte , "description"=>$description, "formateur_id"=> $formateur_id]);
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
    <title>Ajouter un sujet · VeilleHub</title>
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
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>


<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($name ?? '') ?>" placeholder="Ex. Docker pour les débutants">
            <?php if(isset($arr_error["titre"])):?>
                <p class="text-red-500"> <?= htmlspecialchars($arr_error["titre"]) ?></p>
                <?php endif;?>
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
<option value="front" <?= (isset($categorie) && $categorie == "front") ? "selected" : "" ?>>Frontend</option>
<option value="back" <?= (isset($categorie) && $categorie == "back") ? "selected" : "" ?>>Backend</option>
<option value="bdd" <?= (isset($categorie) && $categorie == "bdd") ? "selected" : "" ?>>Base de données</option>
<option value="outils" <?= (isset($categorie) && $categorie == "outils") ? "selected" : "" ?>>Outils</option>
<option value="soft_skills" <?= (isset($categorie) && $categorie == "soft_skills") ? "selected" : "" ?>>Soft skills</option>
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
    <option value="1" <?= (isset($difficulte) && $difficulte == "1") ? "selected" : "" ?>>1 · Facile</option>
    <option value="2" <?= (isset($difficulte) && $difficulte == "2") ? "selected" : "" ?>>2 · Moyen</option>
    <option value="3" <?= (isset($difficulte) && $difficulte == "3") ? "selected" : "" ?>>3 · Difficile</option>
</select>
                <?php if (isset($arr_error["difficulte"])): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($arr_error["difficulte"]) ?>
    </p>
<?php endif; ?>
            </div>
        </div>
  <?php $formatuers = $pdo->query("SELECT formateurs.id, nom_prenom FROM formateurs")->fetchAll(); ?>
        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">formatuer inconnu</option>
                <?php foreach($formatuers as $formatuer):?>
                <option value="<?=$formatuer['id']?>"<?= (isset($formateur_id) && $formateur_id == $formatuer['id']) ? "selected" : "" ?>><?= htmlspecialchars($formatuer["nom_prenom"]) ?></option>
                <?php endforeach;?>
            </select>
            <?php if (isset($arr_error["formateur_id"])): ?>
    <p class="text-red-500">
        <?= htmlspecialchars($arr_error["formateur_id"]) ?>
    </p>
<?php endif; ?>
        </div>
        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
           <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"><?= htmlspecialchars($description ?? '') ?></textarea>
        </div>
        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>
</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
