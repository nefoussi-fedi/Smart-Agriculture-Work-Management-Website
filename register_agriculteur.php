<?php
include("config.php");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $cin = $_POST['cin'];
    $email = $_POST['email'];
    $adresse = $_POST['adresse'];
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password']; 

    try {
        $sql = "INSERT INTO agriculteur (nom, prenom, cin, email, adresse, pseudo, password)
                VALUES (:nom, :prenom, :cin, :email, :adresse, :pseudo, :password)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':cin' => $cin,
            ':email' => $email,
            ':adresse' => $adresse,
            ':pseudo' => $pseudo,
            ':password' => $password
        ]);

        $msg = "success";
    } catch (PDOException $e) {
        $msg = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Agriculteur - Uber-Cueillette</title>
    <link rel="stylesheet" href="register_agri.css">
    <script src="controle_register.js" defer></script>
</head>
<body>

<header>
    <div class="logo">
        <img src="logo.png" alt="Uber-Cueillette Logo" style="height: 40px; vertical-align: middle; margin-right: 10px;">
        Uber-Cueillette
    </div>
    <nav>
        <a href="index.php" style="background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 5px;">Accueil</a>
        <a href="login.php" style="margin-left: 10px;">Connexion</a>
    </nav>
</header>

<div class="container-main">
    <div class="left-panel">
        <h1> Espace Agriculteur</h1>
        <p>Inscrivez-vous pour publier vos offres et trouver de la main d'œuvre qualifiée.</p>
        <img src="image_agri.png" alt="agriculteur">
    </div>

    <div class="right-panel">
        <h2 class="form-title">Inscription Agriculteur</h2>

        <div id="error" class="alert error" style="display:none;"></div>

        <?php if($msg == "success"): ?>
            <div class='alert success'> Inscription réussie ! <a href="login.php">Se connecter</a></div>
        <?php elseif($msg == "error"): ?>
            <div class='alert error'> Une erreur est survenue lors de l'inscription.</div>
        <?php endif; ?>

        <form id="registerForm" action="register_agriculteur.php" method="POST">
            <div class="input-group">
                <input type="text" name="nom" id="nom" placeholder="Nom" required>
            </div>
            <div class="input-group">
                <input type="text" name="prenom" id="prenom" placeholder="Prénom" required>
            </div>
            <div class="input-group">
                <input type="text" name="cin" id="cin" placeholder="CIN (8 chiffres)" required maxlength="8">
            </div>
            <div class="input-group">
                <input type="email" name="email" id="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <input type="text" name="adresse" id="adresse" placeholder="Adresse de l'exploitation" required>
            </div>
            <div class="input-group">
                <input type="text" name="pseudo" id="pseudo" placeholder="Nom d'utilisateur" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" id="password" placeholder="Mot de passe" required>
            </div>

            <div class="btn-area">
                <button type="submit" class="btn-submit">S'inscrire</button>
            </div>
            
            <p style="text-align: center; color: #666;">
                Déjà inscrit ? <a href="login.php" style="color: #2e7d32; font-weight: bold; text-decoration: none;">Se connecter</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>