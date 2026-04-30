<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: commandes.php");
    exit;
}

// Fetch the existing order
$stmt = $pdo->prepare("SELECT * FROM commande WHERE id = ?");
$stmt->execute([$id]);
$commande = $stmt->fetch();

if (!$commande) {
    header("Location: commandes.php");
    exit;
}

// Handle the update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $nom_client = $_POST['nom_client'] ?? '';
    $montant_total = $_POST['montant_total'] ?? 0;
    $statut = $_POST['statut'] ?? 'En attente';

    if (!empty($nom_client)) {
        $updateStmt = $pdo->prepare("UPDATE commande SET nom_client = ?, montant_total = ?, statut = ? WHERE id = ?");
        $updateStmt->execute([$nom_client, $montant_total, $statut, $id]);
        header("Location: commandes.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amal - Modifier Commande</title>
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
            <h1>Modifier Commande</h1>
            <div class="user-profile">
                <span style="color: var(--text-light); font-weight: 500;">Bonjour, Amal</span>
                <img src="https://ui-avatars.com/api/?name=Amal&background=e6ccce&color=9d4e5a" alt="Profil">
            </div>
        </header>

        <div class="table-container animate-fade">
            <div class="table-header">
                <h2>Édition Commande #<?= htmlspecialchars($commande['id']) ?></h2>
            </div>
            <form action="edit_commande.php?id=<?= $id ?>" method="POST">
                <input type="hidden" name="action" value="edit">
                <div class="form-group">
                    <label for="nom_client">Nom du client</label>
                    <input type="text" id="nom_client" name="nom_client" required value="<?= htmlspecialchars($commande['nom_client']) ?>">
                </div>
                <div class="form-group">
                    <label for="montant_total">Montant total (€)</label>
                    <input type="number" id="montant_total" name="montant_total" step="0.01" min="0" required value="<?= htmlspecialchars($commande['montant_total']) ?>">
                </div>
                <div class="form-group">
                    <label for="statut">Statut de la commande</label>
                    <select id="statut" name="statut" required>
                        <option value="En attente" <?= $commande['statut'] === 'En attente' ? 'selected' : '' ?>>En attente</option>
                        <option value="En cours" <?= $commande['statut'] === 'En cours' ? 'selected' : '' ?>>En cours</option>
                        <option value="Terminée" <?= $commande['statut'] === 'Terminée' ? 'selected' : '' ?>>Terminée</option>
                        <option value="Annulée" <?= $commande['statut'] === 'Annulée' ? 'selected' : '' ?>>Annulée</option>
                    </select>
                </div>
                <div style="width: 100%; display: flex; justify-content: flex-end; margin-top: 1rem; gap: 1rem;">
                    <a href="commandes.php" class="btn" style="background: var(--bg-color); color: var(--text); border: 1px solid #ddd;">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
