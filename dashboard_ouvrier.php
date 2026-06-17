<?php
session_start();
require_once("config.php");

// 1. AUTHENTIFICATION
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "ouvrier") {
    header("Location: login.php");
    exit;
}

$id_ouv = $_SESSION['user_id'];

// Récupération des filtres
$f_fruit = $_GET['fruit'] ?? '';
$f_gouv  = $_GET['gouv'] ?? '';
$f_tri   = $_GET['tri_prix'] ?? '';

// 2. REQUÊTE DES OFFRES FILTRÉES
$sql_dispo = "SELECT o.*, f.libelle as fruit, g.libelle as gouv_nom 
             FROM offre o 
             LEFT JOIN type_fruit f ON o.id_type_fruit = f.id_type_fruit
             LEFT JOIN gouvernorat g ON o.id_gouvernorat = g.id_gouvernorat
             WHERE o.id_offre NOT IN (
                 SELECT id_offre FROM candidature WHERE id_ouvrier = ?
             )"; 

$params = [$id_ouv];

// Filtrage par fruit
if (!empty($f_fruit)) {
    $sql_dispo .= " AND f.libelle LIKE ?";
    $params[] = "%$f_fruit%";
}

// Filtrage par gouvernorat
if (!empty($f_gouv)) {
    $sql_dispo .= " AND g.libelle LIKE ?";
    $params[] = "%$f_gouv%";
}

// Gestion du tri par prix
if ($f_tri === 'asc') {
    $sql_dispo .= " ORDER BY o.prix_journee ASC";
} elseif ($f_tri === 'desc') {
    $sql_dispo .= " ORDER BY o.prix_journee DESC";
} else {
    $sql_dispo .= " ORDER BY o.id_offre DESC";
}

try {
    $stmt = $conn->prepare($sql_dispo);
    $stmt->execute($params);
    $offres = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}

// 3. RÉCUPÉRER MES CANDIDATURES (Pour l'historique en bas de page)
$stmt_c = $conn->prepare("SELECT c.*, o.prix_journee, f.libelle as fruit
                          FROM candidature c
                          JOIN offre o ON c.id_offre = o.id_offre
                          JOIN type_fruit f ON o.id_type_fruit = f.id_type_fruit
                          WHERE c.id_ouvrier = ?");
$stmt_c->execute([$id_ouv]);
$candidatures = $stmt_c->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Espace Ouvrier - Uber-Cueillette</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        header { background: #2e7d32; color: white; padding: 15px; display: flex; justify-content: space-between; border-radius: 8px; margin-bottom: 20px; }
        .card { background: white; padding: 15px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #2e7d32; }
        .btn { background: #2e7d32; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; display: inline-block; font-weight: bold; }
        table { width: 100%; background: white; border-collapse: collapse; border-radius: 8px; overflow: hidden; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        .badge { padding: 5px 10px; color: white; border-radius: 4px; font-size: 0.8em; font-weight: bold; }
        .filter-box { background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; gap: 10px; align-items: center; }
        input, select, button { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>

<header>
    <strong>Uber-Cueillette - Espace Ouvrier</strong>
    <a href="logout.php" style="color:white; text-decoration:none; font-weight:bold;">Déconnexion</a>
</header>

<div class="filter-box">
    <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <input type="text" name="fruit" placeholder="Fruit (ex: Tomate)" value="<?= htmlspecialchars($f_fruit) ?>">
        <input type="text" name="gouv" placeholder="Gouvernorat" value="<?= htmlspecialchars($f_gouv) ?>">
        
        <select name="tri_prix">
            <option value="">Trier par prix</option>
            <option value="asc" <?= $f_tri == 'asc' ? 'selected' : '' ?>>Prix croissant</option>
            <option value="desc" <?= $f_tri == 'desc' ? 'selected' : '' ?>>Prix décroissant</option>
        </select>
        
        <button type="submit" style="background: #2e7d32; color: white; cursor: pointer;">Filtrer</button>
        <a href="dashboard_ouvrier.php" style="padding-top: 8px;">Réinitialiser</a>
    </form>
</div>

<h2>Offres disponibles</h2>
<p style="color: #666;">Note : Seules les offres auxquelles vous n'avez pas encore postulé s'affichent ici.</p>

<?php if (empty($offres)): ?>
    <div class="card" style="border-left-color: orange;">
        <p>Aucune nouvelle offre ne correspond à vos critères.</p>
    </div>
<?php else: ?>
    <?php foreach($offres as $o): ?>
        <div class="card">
            <h3><?= htmlspecialchars($o['fruit'] ?? 'Fruit inconnu') ?></h3>
            <p> <strong>Gouvernorat :</strong> <?= htmlspecialchars($o['gouv_nom'] ?? 'Non précisé') ?></p>
            <p> Salaire : <strong><?= $o['prix_journee'] ?> DT / Jour</strong></p>
            <p> Adresse : <?= htmlspecialchars($o['adresse'] ?? 'Non précisée') ?></p>
            <a href="postuler.php?id=<?= $o['id_offre'] ?>" class="btn">Postuler maintenant</a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<hr style="margin: 40px 0;">

<h2>📋 Suivi de mes candidatures</h2>
<table>
    <tr style="background:#eee">
        <th>Fruit</th>
        <th>Salaire</th>
        <th>Statut</th>
    </tr>
    <?php foreach($candidatures as $c): ?>
    <tr>
        <td><?= htmlspecialchars($c['fruit']) ?></td>
        <td><?= htmlspecialchars($c['prix_journee']) ?> DT</td>
        <td>
            <?php 
                $color = 'orange'; 
                if($c['decision'] == 'Accepte') $color = 'green';
                if($c['decision'] == 'Refuse') $color = 'red';
            ?>
            <span class="badge" style="background:<?= $color ?>"><?= $c['decision'] ?></span>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>