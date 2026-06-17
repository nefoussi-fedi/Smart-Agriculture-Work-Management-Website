<?php
session_start();
require_once "config.php"; 

// 1. Vérification de sécurité simplifiée
if (($_SESSION['role'] ?? '') !== "agriculteur") {
    header("Location: login.php");
    exit;
}

$id_offre = $_GET['id_offre'] ?? 0;
$message = "";

// 2. Traitement du formulaire (Logique métier)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['data'])) {
    $stmt = $conn->prepare("UPDATE candidature SET notr=?, commentaire=?, remuneration=? WHERE id_candidature=?");
    
    foreach ($_POST['data'] as $id_cand => $infos) {
        $stmt->execute([$infos['note'], $infos['comm'], $infos['paye'], $id_cand]);
    }
    $message = "Mise à jour effectuée avec succès !";
}

// 3. Récupération des données
$sql = "SELECT c.id_candidature, o.nom, o.prenom, c.notr, c.commentaire, c.remuneration 
        FROM candidature c 
        JOIN ouvrier o ON c.id_ouvrier = o.id_ouvrier 
        WHERE c.id_offre = ? AND c.decision = 'Accepte'"; 
        
$stmt = $conn->prepare($sql);
$stmt->execute([$id_offre]);
$liste = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Évaluation des ouvriers</title>
    <link rel="stylesheet" href="style_evaluation.css">
</head>
<body>

<div class="container">
    <header>
        <h2>Évaluation des ouvriers</h2>
        <a href="dashboard_agriculteur.php" class="btn-back">← Retour</a>
    </header>

    <?php if ($message): ?>
        <div class="alert success"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <table>
            <thead>
                <tr>
                    <th>Ouvrier</th>
                    <th>Note / 10</th>
                    <th>Commentaires</th>
                    <th>Rémunération (DT)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($liste as $row): ?>
                <tr>
                    <td><?= htmlspecialchars("{$row['nom']} {$row['prenom']}") ?></td>
                    <td>
                        <input type="number" name="data[<?= $row['id_candidature'] ?>][note]" 
                               min="0" max="10" value="<?= $row['notr'] ?>" required>
                    </td>
                    <td>
                        <input type="text" name="data[<?= $row['id_candidature'] ?>][comm]" 
                               value="<?= htmlspecialchars($row['commentaire'] ?? '') ?>" placeholder="Observations...">
                    </td>
                    <td>
                        <input type="number" step="0.1" name="data[<?= $row['id_candidature'] ?>][paye]" 
                               value="<?= $row['remuneration'] ?>" required>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($liste): ?>
            <button type="submit" class="btn-save">Enregistrer les données</button>
        <?php else: ?>
            <p class="empty-msg">Aucun ouvrier accepté pour ce chantier.</p>
        <?php endif; ?>
    </form>
</div>

</body>
</html>