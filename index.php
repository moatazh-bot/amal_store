<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

// Statistiques pour le dashboard
$totalStock = $pdo->query("SELECT SUM(quantite) as total FROM stock")->fetch()['total'] ?? 0;
$totalCommandes = $pdo->query("SELECT COUNT(*) as total FROM commande")->fetch()['total'] ?? 0;
$totalRevenus = $pdo->query("SELECT SUM(montant_total) as total FROM commande WHERE statut != 'Annulée'")->fetch()['total'] ?? 0;
$totalRessources = $pdo->query("SELECT SUM(quantite_disponible) as total FROM ressource")->fetch()['total'] ?? 0;

// Dernières commandes
$dernieresCommandes = $pdo->query("SELECT * FROM commande ORDER BY date_commande DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amal - Tableau de bord</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <h2>Amal Wool</h2>
            <span>Atelier de création</span>
        </div>
        <ul class="nav-links">
            <li><a href="index.php" class="active"><i class="ri-dashboard-line"></i> Tableau de bord</a></li>
            <li><a href="stock.php"><i class="ri-box-3-line"></i> Stock (Produits)</a></li>
            <li><a href="ressources.php"><i class="ri-leaf-line"></i> Matières (Laine)</a></li>
            <li><a href="commandes.php"><i class="ri-shopping-cart-2-line"></i> Commandes</a></li>
            <li style="margin-top: auto;"><a href="logout.php" style="color: var(--danger);"><i class="ri-logout-box-r-line"></i> Déconnexion</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header>
            <h1>Tableau de bord</h1>
            <div class="user-profile">
                <span style="color: var(--text-light); font-weight: 500;">Bonjour, Amal</span>
                <img src="https://ui-avatars.com/api/?name=Amal&background=e6ccce&color=9d4e5a" alt="Profil">
            </div>
        </header>

        <div class="dashboard-cards animate-fade">
            <div class="card">
                <div class="card-icon"><i class="ri-box-3-fill"></i></div>
                <div class="card-info">
                    <h3>Produits en stock</h3>
                    <p><?= htmlspecialchars($totalStock) ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon" style="color: var(--success); background: rgba(74, 124, 89, 0.2);"><i class="ri-money-euro-circle-fill"></i></div>
                <div class="card-info">
                    <h3>Revenus générés</h3>
                    <p><?= number_format($totalRevenus, 2) ?> €</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon" style="color: var(--warning); background: rgba(212, 163, 115, 0.2);"><i class="ri-shopping-bag-fill"></i></div>
                <div class="card-info">
                    <h3>Total Commandes</h3>
                    <p><?= htmlspecialchars($totalCommandes) ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon" style="color: var(--text); background: rgba(44, 36, 37, 0.1);"><i class="ri-leaf-fill"></i></div>
                <div class="card-info">
                    <h3>Laine disponible (kg)</h3>
                    <p><?= htmlspecialchars($totalRessources) ?></p>
                </div>
            </div>
        </div>

        <div class="table-container animate-fade" style="animation-delay: 0.2s;">
            <div class="table-header">
                <h2>Dernières commandes</h2>
                <a href="commandes.php" class="btn btn-primary">Voir tout</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($dernieresCommandes as $cmd): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($cmd['id']) ?></td>
                        <td><?= htmlspecialchars($cmd['nom_client']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>
                        <td><?= number_format($cmd['montant_total'], 2) ?> €</td>
                        <td>
                            <?php 
                                $statusClass = strtolower(str_replace(' ', '-', $cmd['statut']));
                                $statusClass = str_replace('é', 'e', $statusClass);
                            ?>
                            <span class="status <?= $statusClass ?>"><?= htmlspecialchars($cmd['statut']) ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($dernieresCommandes)): ?>
                    <tr><td colspan="5" style="text-align: center;">Aucune commande pour le moment.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
