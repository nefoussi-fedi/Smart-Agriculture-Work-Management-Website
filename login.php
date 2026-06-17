<?php
session_start();
include("config.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pseudo = isset($_POST['pseudo']) ? trim($_POST['pseudo']) : "";
    $password = isset($_POST['password']) ? trim($_POST['password']) : "";

    if (!empty($pseudo) && !empty($password)) {
        try {
            $user = null;
            $role = "";
            $redirect = "";
            $id_column = ""; 

            // 1. Recherche Agriculteur
            $sql1 = "SELECT * FROM agriculteur WHERE pseudo = :p";
            $stmt1 = $conn->prepare($sql1);
            $stmt1->execute([':p' => $pseudo]);
            $res = $stmt1->fetch(PDO::FETCH_ASSOC);

            if ($res) {
                $user = $res;
                $role = "agriculteur";
                $redirect = "dashboard_agriculteur.php";
                $id_column = "id_agriculteur";
            } else {
                // 2. Recherche Ouvrier
                $sql2 = "SELECT * FROM ouvrier WHERE pseudo = :p";
                $stmt2 = $conn->prepare($sql2);
                $stmt2->execute([':p' => $pseudo]);
                $res = $stmt2->fetch(PDO::FETCH_ASSOC);

                if ($res) {
                    $user = $res;
                    $role = "ouvrier";
                    $redirect = "dashboard_ouvrier.php";
                    $id_column = "id_ouvrier";
                }
            }

            if ($user) {
                // Vérification du mot de passe (Clair ou Haché)
                if (password_verify($password, $user['password']) || $password === $user['password']) {
                    
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user[$id_column]; 
                    $_SESSION['pseudo'] = $user['pseudo'];
                    $_SESSION['role'] = $role;

                    header("Location: " . $redirect);
                    exit();
                } else {
                    $error = "Mot de passe incorrect.";
                }
            } else {
                $error = "Utilisateur introuvable.";
            }

        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Uber-Cueillette</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<header>
    <div class="logo">
        <img src="logo.png" alt="Uber-Cueillette Logo" style="height: 40px; vertical-align: middle; margin-right: 10px;">
        Uber-Cueillette
    </div>
    <nav>
        <a href="index.php" style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 5px;">Accueil</a>
    </nav>
</header>

<div class="container-main">
    <div class="left-panel">
        <h1>Bon retour !</h1>
        <p>Accédez à votre espace pour gérer vos offres ou vos missions de récolte.</p>
        <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef" alt="Champ">
    </div>

    <div class="right-panel">
        <h2 class="form-title">Connexion</h2>

        <?php if (!empty($error)): ?>
            <div class="error-box"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="input-group">
                <input type="text" name="pseudo" placeholder="Nom d'utilisateur" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Mot de passe" required>
            </div>

            <div class="btn-area">
                <button type="submit" class="btn-submit">Se connecter</button>
            </div>

            <div class="register-links">
                Pas encore inscrit ? <br>
                S'inscrire en tant qu' <a href="register_agriculteur.php">Agriculteur</a> ou <a href="register_ouvrier.php">Ouvrier</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php
?>