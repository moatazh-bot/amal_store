<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $nom_client = $_POST['nom_client'] ?? '';
    $montant_total = $_POST['montant_total'] ?? 0;
    $statut = $_POST['statut'] ?? 'En attente';

    if (!empty($nom_client)) {
        $stmt = $pdo->prepare("INSERT INTO commande (nom_client, montant_total, statut) VALUES (?, ?, ?)");
        $stmt->execute([$nom_client, $montant_total, $statut]);
        header("Location: commandes.php");
        exit;
    }
}

// Mise à jour du statut
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $statut = $_GET['update_status'];
    $valid_status = ['En attente', 'En cours', 'Terminée', 'Annulée'];
    if(in_array($statut, $valid_status)){
        $stmt = $pdo->prepare("UPDATE commande SET statut = ? WHERE id = ?");
        $stmt->execute([$statut, $id]);
    }
    header("Location: commandes.php");
    exit;
}

// Traitement de la suppression
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM commande WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: commandes.php");
    exit;
}

$commandes = $pdo->query("SELECT * FROM commande ORDER BY date_commande DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amal - Commandes</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
</head>
<body>

    <aside class="sidebar">
        <div class="brand">
            <h2>Amal Wool</h2>
            <span>Atelier de création</span>
        </div>
        <ul class="nav-links">
            <li><a href="index.php"><i class="ri-dashboard-line"></i> Tableau de bord</a></li>
            <li><a href="stock.php"><i class="ri-box-3-line"></i> Stock (Produits)</a></li>
            <li><a href="ressources.php"><i class="ri-leaf-line"></i> Matières (Laine)</a></li>
            <li><a href="commandes.php" class="active"><i class="ri-shopping-cart-2-line"></i> Commandes</a></li>
            <li style="margin-top: auto;"><a href="logout.php" style="color: var(--danger);"><i class="ri-logout-box-r-line"></i> Déconnexion</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header>
            <h1>Gestion des Commandes</h1>
            <div class="user-profile">
                <span style="color: var(--text-light); font-weight: 500;">Bonjour, Amal</span>
                <img src="https://ui-avatars.com/api/?name=Amal&background=e6ccce&color=9d4e5a" alt="Profil">
            </div>
        </header>

        <div class="table-container animate-fade">
            <div class="table-header">
                <h2>Nouvelle commande</h2>
            </div>
            <form action="commandes.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="nom_client">Nom du client</label>
                    <input type="text" id="nom_client" name="nom_client" required placeholder="Ex: Jean Dupont">
                </div>
                <div class="form-group">
                    <label for="montant_total">Montant total (€)</label>
                    <input type="number" id="montant_total" name="montant_total" step="0.01" min="0" required placeholder="Ex: 150.00">
                </div>
                <div class="form-group">
                    <label for="statut">Statut initial</label>
                    <select id="statut" name="statut" required>
                        <option value="En attente">En attente</option>
                        <option value="En cours">En cours</option>
                        <option value="Terminée">Terminée</option>
                    </select>
                </div>
                <div style="width: 100%; display: flex; justify-content: flex-end; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary"><i class="ri-add-line"></i> Enregistrer commande</button>
                </div>
            </form>
        </div>

        <div class="table-container animate-fade" style="animation-delay: 0.2s;">
            <div class="table-header">
                <h2>Historique des commandes</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Date de commande</th>
                        <th>Montant</th>
                        <th>Statut actuel</th>
                        <th>Changer Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($commandes as $cmd): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($cmd['id']) ?></td>
                        <td><strong><?= htmlspecialchars($cmd['nom_client']) ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>
                        <td><?= number_format($cmd['montant_total'], 2) ?> €</td>
                        <td>
                            <?php 
                                $statusClass = strtolower(str_replace(' ', '-', $cmd['statut']));
                                $statusClass = str_replace('é', 'e', $statusClass);
                            ?>
                            <span class="status <?= $statusClass ?>"><?= htmlspecialchars($cmd['statut']) ?></span>
                        </td>
                        <td>
                            <select onchange="window.location.href='commandes.php?id=<?= $cmd['id'] ?>&update_status='+this.value" style="padding: 0.3rem; border-radius: 4px; border: 1px solid var(--border);">
                                <option value="" disabled selected>Modifier...</option>
                                <option value="En attente">En attente</option>
                                <option value="En cours">En cours</option>
                                <option value="Terminée">Terminée</option>
                                <option value="Annulée">Annulée</option>
                            </select>
                        </td>
                        <td class="actions">
                            <a href="edit_commande.php?id=<?= $cmd['id'] ?>" class="btn-icon" style="color: var(--primary); border-color: var(--primary); margin-right: 0.5rem;">
                                <i class="ri-edit-line"></i>
                            </a>
                            <a href="commandes.php?delete=<?= $cmd['id'] ?>" class="btn-icon" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?');" style="color: var(--danger); border-color: var(--danger);">
                                <i class="ri-delete-bin-line"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($commandes)): ?>
                    <tr><td colspan="6" style="text-align: center;">Aucune commande enregistrée.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
