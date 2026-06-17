<?php
require_once("config.php");

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $cin = $_POST['cin'];
    $email = $_POST['email'];
    $pseudo = $_POST['pseudo'];
    $password = $_POST['password']; 
    $desc = $_POST['description'] ?? '';

    try {
        if (!empty($_FILES['photo']['tmp_name'])) {
            $file = $_FILES['photo'];
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png'];

            if (in_array($extension, $allowed_ext)) {
                $photoData = file_get_contents($file['tmp_name']);
                $sql = "INSERT INTO ouvrier (nom, prenom, CIN, email, pseudo, password, description, photo) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(1, $nom);
                $stmt->bindParam(2, $prenom);
                $stmt->bindParam(3, $cin);
                $stmt->bindParam(4, $email);
                $stmt->bindParam(5, $pseudo);
                $stmt->bindParam(6, $password);
                $stmt->bindParam(7, $desc);
                $stmt->bindParam(8, $photoData, PDO::PARAM_LOB);
                
                if ($stmt->execute()) {
                    header("Location: login.php?success=1");
                    exit;
                }
            } else { $msg = "format"; }
        } else { $msg = "photo"; }
    } catch (PDOException $e) { $msg = "db"; }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Ouvrier - Uber-Cueillette</title>
    <link rel="stylesheet" href="register_ouvrier.css">
    <script src="controle_registre_ouvrier.js" defer></script>
</head>
<body>

<header>
    <div class="logo">
        <img src="logo.png" alt="Uber-Cueillette Logo" style="height: 40px; vertical-align: middle; margin-right: 10px;">
        Uber-Cueillette
    </div>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="login.php">Connexion</a>
    </nav>
</header>

<div class="container-main">
    <div class="left-panel">
        <h1> Inscription Ouvrier</h1>
        <p>Postulez aux offres et gérez vos missions facilement.</p>
        <img src="image_ouvr.jpg" alt="Ouvrier">
    </div>

    <div class="right-panel">
        <h2 class="form-title">Créer un compte</h2>

        <div id="error" class="alert" style="display:none;"></div>

        <?php if($msg == "format") echo "<div class='alert'>JPG ou PNG uniquement.</div>"; ?>
        <?php if($msg == "photo") echo "<div class='alert'> La photo est obligatoire.</div>"; ?>
        <?php if($msg == "db") echo "<div class='alert'>Erreur lors de l'enregistrement.</div>"; ?>

        <form id="registerForm" action="register_ouvrier.php" method="POST" enctype="multipart/form-data">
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
                <input type="text" name="pseudo" id="pseudo" placeholder="Nom d'utilisateur" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" id="password" placeholder="Mot de passe" required>
            </div>
            <div class="input-group">
                <textarea name="description" placeholder="Votre expérience..." rows="2"></textarea>
            </div>
            <div class="input-group">
                <label>Photo de profil</label>
                <input type="file" name="photo" id="photo" accept="image/jpeg, image/png" required>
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