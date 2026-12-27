
<?php
session_start();
require __DIR__ . "/./database.php";
if($_SERVER["REQUEST_METHOD"] === "POST"){


$error_message = [];
$email = $_POST["email"];
$password = $_POST["password"];

$sql = $pdo->prepare("SELECT * from formateurs WHERE formateurs.email = :email");
$sql->execute(["email"=>$email]);
$info = $sql->fetch();

if(!$info){
    $error_message["email"] = "email incorrect";
}
else if(!password_verify($password, $info["password"])){
    $error_message["password"] = "password incorrect";
}   
else
    {
        $_SESSION["nom_prenom"] = $info["nom_prenom"];
        $_SESSION["id"] = $info["id"];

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
    <title>VeilleHub | Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 flex items-center justify-center p-5">

    <main class="w-full max-w-md">

        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-600 text-white text-2xl shadow-lg shadow-indigo-200 mb-4">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <h1 class="text-3xl font-extrabold text-slate-900">
                Veille<span class="text-indigo-600">Hub</span>
            </h1>

            <p class="text-slate-500 mt-2 text-sm">
                Connectez-vous à votre espace formateur
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 p-8">

            <div class="mb-7">
                <h2 class="text-2xl font-bold text-slate-800">
                    Bienvenue !
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Entrez vos identifiants pour continuer.
                </p>
            </div>

            <form action="login.php" method="POST" class="space-y-5">

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Adresse email
                    </label>

                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="exemple@email.com"
                            required

                            class=" text-white w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 text-sm"
                        >
                        <?php if(isset($error_message["email"])):?>
                <p class="text-red-500"> <?= htmlspecialchars($error_message["email"]) ?></p>
                <?php endif;?>
                    </div>
                </div>
                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-semibold text-slate-700">
                            Mot de passe
                        </label>
                    </div>

                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                        <input
                       
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Votre mot de passe"
                            required
                            class="  text-white w-full pl-11 pr-12 py-3 rounded-xl border border-slate-200 outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 text-sm"
                        >
                        <?php if(isset($error_message["password"])):?>
                <p class="text-red-500"> <?= htmlspecialchars($error_message["password"]) ?></p>
                <?php endif;?>
                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 transition"
                        >
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3.5 rounded-xl transition duration-200 shadow-lg shadow-indigo-200 flex items-center justify-center gap-2"
                >
                    Se connecter
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </button>

            </form>

        </div>

        <p class="text-center text-xs text-slate-400 mt-7">
            © 2026 VeilleHub. Tous droits réservés.
        </p>

    </main>
    <script>
        const togglePassword = document.getElementById("togglePassword");
        const password = document.getElementById("password");

        togglePassword.addEventListener("click", function () {
            if (password.type === "password") {
                password.type = "text";
                this.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
            } else {
                password.type = "password";
                this.innerHTML = '<i class="fa-regular fa-eye"></i>';
            }
        });
    </script>

</body>
</html>