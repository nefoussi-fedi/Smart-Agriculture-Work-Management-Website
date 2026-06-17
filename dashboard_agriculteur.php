<?php
session_start();
require_once("config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "agriculteur") {
    header("Location: login.php");
    exit;
}

$id_agri = $_SESSION['user_id'];
$aujourdhui = date('Y-m-d'); 

$stmt_profil = $conn->prepare("SELECT * FROM agriculteur WHERE id_agriculteur = ?");
$stmt_profil->execute([$id_agri]);
$profil = $stmt_profil->fetch(PDO::FETCH_ASSOC);

$sql = "SELECT o.*, f.libelle as fruit, g.libelle as gouv 
        FROM offre o 
        JOIN type_fruit f ON o.id_type_fruit = f.id_type_fruit
        JOIN gouvernorat g ON o.id_gouvernorat = g.id_gouvernorat
        WHERE o.id_agriculteur = ?
        ORDER BY o.date_fin DESC"; 
$stmt = $conn->prepare($sql);
$stmt->execute([$id_agri]);
$offres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Agriculteur - Uber-Cueillette</title>
    <link rel="stylesheet" href="dashboard_agriculteur.css">
</head>
<body>

<header style="background: #1b5e20; color: white; padding: 10px 20px; display: flex; justify-content: space-between; align-items: center;">
    <div class="logo">
        <img src="logo.png" alt="Logo" style="height: 40px; vertical-align: middle; margin-right: 10px;">
        Uber-Cueillette
    </div>
    <nav>
        <a href="dashboard_agriculteur.php" style="color: white; text-decoration: none; margin-left: 15px;">Mon Dashboard</a>
        <a href="ajouter_offre.php" style="color: white; text-decoration: none; margin-left: 15px;">Publier une Offre</a>
        <a href="logout.php" style="color: white; text-decoration: none; margin-left: 15px;">Déconnexion</a>
    </nav>
</header>

<div class="container" style="max-width: 1200px; margin: 20px auto; padding: 0 20px;">
    
    <section id="profil" style="background:#fff; padding:20px; border-radius:10px; margin-bottom:30px; box-shadow:0 4px 6px rgba(0,0,0,0.1);">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2>Bienvenue, <?= htmlspecialchars($profil['nom'] . ' ' . $profil['prenom']) ?> </h2>
                <p><b> Email :</b> <?= htmlspecialchars($profil['email']) ?></p>
            </div>
            <a href="modifier_profil_agri.php">
                <button style="background: #2e7d32; color: white; padding: 10px 15px; border-radius: 5px; cursor: pointer; border: none;">Modifier mon profil</button>
            </a>
        </div>
    </section>

    <section id="mesoffres">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h2>Gestion de mes récoltes</h2>
            <a href="ajouter_offre.php" style="text-decoration: none;">
                <button style="background: #1b5e20; color: white; padding: 10px 15px; border-radius: 5px; cursor: pointer; border: none;">+ Nouvelle Offre</button>
            </a>
        </div>

        <table style="width:100%; border-collapse: collapse; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <thead>
                <tr style="background: #e8f5e9; text-align: left; border-bottom: 2px solid #2e7d32;">
                    <th style="padding: 15px;">Fruit</th>
                    <th style="padding: 15px;">Région</th>
                    <th style="padding: 15px;">Recrutement</th>
                    <th style="padding: 15px;">Date Fin</th>
                    <th style="padding: 15px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($offres as $o): 
                    // Compter les ouvriers acceptés
                    $st = $conn->prepare("SELECT COUNT(*) FROM candidature WHERE id_offre = ? AND decision = 'Accepté'");
                    $st->execute([$o['id_offre']]);
                    $acceptes = $st->fetchColumn();
                    
                    // Vérifier si le chantier est fini
                    $est_termine = ($aujourdhui > $o['date_fin']);
                ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px; font-weight: bold;"><?= htmlspecialchars($o['fruit']) ?></td>
                    <td style="padding: 15px;"><?= htmlspecialchars($o['gouv']) ?></td>
                    <td style="padding: 15px; font-weight: bold; color: #2e7d32;">
                        <?= $acceptes ?> / <?= $o['nombre_ouvriers'] ?>
                    </td>
                    <td style="padding: 15px;"><?= date('d/m/Y', strtotime($o['date_fin'])) ?></td>
                    <td style="padding: 15px; display: flex; gap: 10px;">
                        
                        <?php if ($est_termine): ?>
                            <a href="evaluer_ouvriers.php?id_offre=<?= $o['id_offre'] ?>">
                                <button style="background: #f39c12; color: white; padding: 5px 12px; border-radius: 3px; cursor: pointer; border: none;">
                                     Clôturer & Noter
                                </button>
                            </a>
                        <?php else: ?>
                            <a href="voir_postulants.php?id=<?= $o['id_offre'] ?>">
                                <button style="background: #2e7d32; color: white; padding: 5px 12px; border-radius: 3px; cursor: pointer; border: none;">
                                    Gérer
                                </button>
                            </a>
                        <?php endif; ?>

                        <?php if($acceptes == 0): ?>
                            <a href="supprimer_offre.php?id=<?= $o['id_offre'] ?>" onclick="return confirm('Supprimer cette offre ?')">
                                <button style="background: #d32f2f; color: white; padding: 5px 12px; border-radius: 3px; cursor: pointer; border: none;">
                                    Supprimer
                                </button>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</div>

</body>
</html>