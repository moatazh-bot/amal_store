<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: stock.php");
    exit;
}

// Fetch the existing product
$stmt = $pdo->prepare("SELECT * FROM stock WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    header("Location: stock.php");
    exit;
}

// Handle the update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $nom = $_POST['nom'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    $prix = $_POST['prix'] ?? 0;
    $quantite = $_POST['quantite'] ?? 0;

    if (!empty($nom) && !empty($categorie)) {
        $updateStmt = $pdo->prepare("UPDATE stock SET nom = ?, categorie = ?, prix = ?, quantite = ? WHERE id = ?");
        $updateStmt->execute([$nom, $categorie, $prix, $quantite, $id]);
        header("Location: stock.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amal - Modifier Produit</title>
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
            <li><a href="stock.php" class="active"><i class="ri-box-3-line"></i> Stock (Produits)</a></li>
            <li><a href="ressources.php"><i class="ri-leaf-line"></i> Matières (Laine)</a></li>
            <li><a href="commandes.php"><i class="ri-shopping-cart-2-line"></i> Commandes</a></li>
            <li style="margin-top: auto;"><a href="logout.php" style="color: var(--danger);"><i class="ri-logout-box-r-line"></i> Déconnexion</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header>
            <h1>Modifier Produit</h1>
            <div class="user-profile">
                <span style="color: var(--text-light); font-weight: 500;">Bonjour, Amal</span>
                <img src="https://ui-avatars.com/api/?name=Amal&background=e6ccce&color=9d4e5a" alt="Profil">
            </div>
        </header>

        <div class="table-container animate-fade">
            <div class="table-header">
                <h2>Édition : <?= htmlspecialchars($produit['nom']) ?></h2>
            </div>
            <form action="edit_stock.php?id=<?= $id ?>" method="POST">
                <input type="hidden" name="action" value="edit">
                <div class="form-group">
                    <label for="nom">Nom du produit</label>
                    <input type="text" id="nom" name="nom" required value="<?= htmlspecialchars($produit['nom']) ?>">
                </div>
                <div class="form-group">
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="categorie" required>
                        <option value="Pulls" <?= $produit['categorie'] === 'Pulls' ? 'selected' : '' ?>>Pulls</option>
                        <option value="Echarpes" <?= $produit['categorie'] === 'Echarpes' ? 'selected' : '' ?>>Echarpes</option>
                        <option value="Bonnets" <?= $produit['categorie'] === 'Bonnets' ? 'selected' : '' ?>>Bonnets</option>
                        <option value="Gants" <?= $produit['categorie'] === 'Gants' ? 'selected' : '' ?>>Gants</option>
                        <option value="Plaids" <?= $produit['categorie'] === 'Plaids' ? 'selected' : '' ?>>Plaids</option>
                        <option value="Autre" <?= $produit['categorie'] === 'Autre' ? 'selected' : '' ?>>Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="prix">Prix unitaire (€)</label>
                    <input type="number" id="prix" name="prix" step="0.01" min="0" required value="<?= htmlspecialchars($produit['prix']) ?>">
                </div>
                <div class="form-group">
                    <label for="quantite">Quantité</label>
                    <input type="number" id="quantite" name="quantite" min="0" required value="<?= htmlspecialchars($produit['quantite']) ?>">
                </div>
                <div style="width: 100%; display: flex; justify-content: flex-end; margin-top: 1rem; gap: 1rem;">
                    <a href="stock.php" class="btn" style="background: var(--bg-color); color: var(--text); border: 1px solid #ddd;">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
