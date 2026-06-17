<?php
session_start();
require_once("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "agriculteur") {
    header("Location: login.php");
    exit;
}

$id_offre = $_GET['id'] ?? null;
if (!$id_offre) {
    header("Location: dashboard_agriculteur.php");
    exit;
}

// Traitement de l'acceptation ou du refus
if (isset($_GET['action']) && isset($_GET['id_cand'])) {
    $action = ($_GET['action'] == 'accepter') ? 'Accepte' : 'Refuse';
    $id_cand = $_GET['id_cand'];

    // Vérifier si le quota n'est pas déjà atteint avant d'accepter
    $stmt_check = $conn->prepare("SELECT o.nombre_ouvriers, (SELECT COUNT(*) FROM candidature WHERE id_offre = o.id_offre AND decision = 'Accepte') as total_acceptes 
                                  FROM offre o WHERE o.id_offre = ?");
    $stmt_check->execute([$id_offre]);
    $offre_info = $stmt_check->fetch();

    if ($action == 'Accepte' && $offre_info['total_acceptes'] >= $offre_info['nombre_ouvriers']) {
        $error = "Quota déjà atteint pour cette offre.";
    } else {
        $stmt_update = $conn->prepare("UPDATE candidature SET decision = ? WHERE id_candidature = ?");
        $stmt_update->execute([$action, $id_cand]);
        header("Location: voir_postulants.php?id=" . $id_offre);
        exit;
    }
}

// Récupérer la liste des postulants avec leur moyenne de notes
$sql = "SELECT c.id_candidature, c.decision, o.nom, o.prenom, o.photo, o.description,
        (SELECT AVG(notr) FROM candidature WHERE id_ouvrier = o.id_ouvrier AND notr > 0) as moyenne_notes
        FROM candidature c
        JOIN ouvrier o ON c.id_ouvrier = o.id_ouvrier
        WHERE c.id_offre = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id_offre]);
$postulants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Postulants - Uber-Cueillette</title>
    <link rel="stylesheet" href="voir_postulants.css">
</head>
<body style="background: #f4f7f6; font-family: Arial, sans-serif; margin: 0; padding: 0;">

<header style="background: #1b5e20; color: white; padding: 15px 20px; display: flex; align-items: center; justify-content: space-between;">
    <h2 style="margin: 0;"> Candidatures pour l'offre</h2>
    <a href="dashboard_agriculteur.php" style="color: white; text-decoration: none; font-weight: bold;">← Retour Dashboard</a>
</header>

<div class="container" style="max-width: 900px; margin: 30px auto; padding: 0 20px;">
    
    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <?php foreach ($postulants as $p): ?>
        <div class="card-ouvrier">
            <?php if (!empty($p['photo'])): ?>
                <img src="data:image/jpeg;base64,<?= base64_encode($p['photo']) ?>" class="photo-profil">
            <?php else: ?>
                <div class="photo-profil placeholder">Sans photo</div>
            <?php endif; ?>

            <div class="info-ouvrier">
                <h3><?= htmlspecialchars($p['nom'] . " " . $p['prenom']) ?></h3>
                <p class="note"> Note : <?= $p['moyenne_notes'] ? round($p['moyenne_notes'], 1) . "/10" : "Nouveau" ?></p>
                <p class="description"><i><?= htmlspecialchars($p['description']) ?></i></p>
                <p>Statut : <span class="status-badge <?= str_replace(' ', '', $p['decision']) ?>"><?= $p['decision'] ?></span></p>
            </div>

            <div class="actions">
                <?php if ($p['decision'] == 'En cours'): ?>
                    <a href="voir_postulants.php?id=<?= $id_offre ?>&id_cand=<?= $p['id_candidature'] ?>&action=accepter" 
                       onclick="return confirm('Accepter cet ouvrier ?')">
                        <button class="btn-accepter">Accepter</button>
                    </a>
                    <a href="voir_postulants.php?id=<?= $id_offre ?>&id_cand=<?= $p['id_candidature'] ?>&action=refuser" 
                       onclick="return confirm('Refuser cet ouvrier ?')">
                        <button class="btn-refuser">Refuser</button>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($postulants)): ?>
        <p style="text-align: center; color: #666;">Aucune candidature pour le moment.</p>
    <?php endif; ?>
</div>

<script src="controle_dashboard_agri.js"></script>
</body>
</html>