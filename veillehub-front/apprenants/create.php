<?php 
require __DIR__ . "/../phpsessid.php";
require __DIR__ . "/../database.php";
$arr_error = [];
if($_SERVER["REQUEST_METHOD"] === "POST" ){
    $name = $_POST['nom'];
    $prenom  = $_POST['prenom'];
    $email  = $_POST['email'];
    $classe  = $_POST['classe'];
    if(empty($name)){
   $arr_error["name"]  = "enter your name please";
   }
    if (empty($prenom)){
    $arr_error["prenom"] = "enter your nackname";}
    if (empty($email)) {
    $arr_error["email"] = "enter your email.";}
    $s = $pdo->prepare("SELECT email from apprenants where email = :email");
    $s->execute(["email"=> $email]);
    $check = $s->fetchColumn();
    if($check){
        $arr_error["email_check"] = "this email already exist.";}
     if (empty($classe)) {
    $arr_error["classe"] = "enter your classe";}
if(empty($arr_error)){
    $sql = $pdo->prepare("INSERT INTO apprenants(nom, prenom, email, classe)VALUES(:nom, :prenom, :email, :classe)");
    $sql->execute(["nom" => $name, "prenom"=>$prenom , "email"=>$email , "classe"=>$classe]);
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
    <title>Ajouter un apprenant · VeilleHub</title>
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
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if(isset($arr_error["email_check"])):?>

<div class="alert alert-error">
    <ul>
        <li><?= htmlspecialchars($arr_error["email_check"])?></li>
    </ul>
</div>
<?php endif ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="create.php" novalidate>
        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($name ?? '') ?>">
                 <?php if(isset($arr_error["name"])):?>
                <p class="text-red-500"> <?= htmlspecialchars($arr_error["name"]) ?></p>
                <?php endif;?>
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom ?? '') ?>">
                <?php if(isset($arr_error["prenom"])):?>
                <p class="text-red-500"> <?=htmlspecialchars($arr_error["prenom"])?></p>
                <?php endif;?>
            </div>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" placeholder="prenom.nom@example.com">
            <?php if(isset($arr_error["email"])):?>
                <p class="text-red-500"> <?=htmlspecialchars($arr_error["email"])?></p>
                <?php endif;?>
        </div>
        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="<?= htmlspecialchars($classe ?? '') ?>">
            <?php if(isset($arr_error["classe"])):?>
                <p class="text-red-500"> <?=htmlspecialchars($arr_error["classe"])?></p>
                <?php endif;?>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit" name="save">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
