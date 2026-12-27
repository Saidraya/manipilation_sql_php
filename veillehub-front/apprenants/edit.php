<?php
require __DIR__ . "/../phpsessid.php";
$id = $_GET["id"];
require __DIR__ . "/../database.php";
$sql = $pdo->prepare("SELECT * FROM apprenants WHERE id = :id");
$sql->execute(["id" => $id]);
$apprenants = $sql->fetch();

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
    $s = $pdo->prepare("SELECT email from apprenants where email = :email AND id != :id");
    $s->execute(["email"=> $email, "id"=>$id]);
    $check = $s->fetchColumn();

    if($check){
        $arr_error["email_check"] = "this email already exist.";}
     if (empty($classe)) {
    $arr_error["classe"] = "enter your classe";}
if(empty($arr_error)){
     $sql = $pdo->prepare("UPDATE apprenants SET nom = :name, prenom = :prenom, classe = :classe, email = :email WHERE apprenants.id = :id;");
    $sql->execute(["name" => $name, "prenom"=>$prenom , "classe"=>$classe , "email"=>$email, "id"=>$id]);
    header("Location: index.php");
    exit;
}
}
// for keep what user write when something wrong happen like invalid input
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($arr_error)) {
    $apprenants["nom"] = $name;
    $apprenants["prenom"] = $prenom;
    $apprenants["email"] = $email;
    $apprenants["classe"] = $classe;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un apprenant · VeilleHub</title>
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
<?php if(isset($arr_error["email_check"])):?>

<div class="alert alert-error">
    <ul>
        <li><?= htmlspecialchars($arr_error["email_check"])?></li>
    </ul>
</div>
<?php endif ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="edit.php?id=<?= $id ?>" novalidate>

        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?=htmlspecialchars($apprenants['nom'])?>">
                 <?php if(isset($arr_error["name"])):?>
                <p class="text-red-500"> <?= htmlspecialchars($arr_error["name"]) ?></p>
                <?php endif;?>
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?=htmlspecialchars($apprenants['prenom'])?>">
                <?php if(isset($arr_error["prenom"])):?>
                <p class="text-red-500"> <?=htmlspecialchars($arr_error["prenom"])?></p>
                <?php endif;?>
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?=htmlspecialchars($apprenants['email'])?>">
            <?php if(isset($arr_error["email"])):?>
                <p class="text-red-500"> <?=htmlspecialchars($arr_error["email"])?></p>
                <?php endif;?>
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe" value="<?=htmlspecialchars($apprenants['classe'])?>">
            <?php if(isset($arr_error["classe"])):?>
                <p class="text-red-500"> <?=htmlspecialchars($arr_error["classe"])?></p>
                <?php endif;?>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
