<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $nom = $_POST['nom'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    $prix = $_POST['prix'] ?? 0;
    $quantite = $_POST['quantite'] ?? 0;

    if (!empty($nom) && !empty($categorie)) {
        $stmt = $pdo->prepare("INSERT INTO stock (nom, categorie, prix, quantite) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $categorie, $prix, $quantite]);
        header("Location: stock.php");
        exit;
    }
}

// Traitement de la suppression
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM stock WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: stock.php");
    exit;
}

$produits = $pdo->query("SELECT * FROM stock ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amal - Stock</title>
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
            <h1>Gestion du Stock</h1>
            <div class="user-profile">
                <span style="color: var(--text-light); font-weight: 500;">Bonjour, Amal</span>
                <img src="https://ui-avatars.com/api/?name=Amal&background=e6ccce&color=9d4e5a" alt="Profil">
            </div>
        </header>

        <div class="table-container animate-fade">
            <div class="table-header">
                <h2>Ajouter un produit fini</h2>
            </div>
            <form action="stock.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="nom">Nom du produit</label>
                    <input type="text" id="nom" name="nom" required placeholder="Ex: Pull d'hiver">
                </div>
                <div class="form-group">
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="categorie" required>
                        <option value="">Sélectionner</option>
                        <option value="Pulls">Pulls</option>
                        <option value="Echarpes">Echarpes</option>
                        <option value="Bonnets">Bonnets</option>
                        <option value="Gants">Gants</option>
                        <option value="Plaids">Plaids</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="prix">Prix unitaire (€)</label>
                    <input type="number" id="prix" name="prix" step="0.01" min="0" required placeholder="Ex: 45.00">
                </div>
                <div class="form-group">
                    <label for="quantite">Quantité</label>
                    <input type="number" id="quantite" name="quantite" min="0" required placeholder="Ex: 10">
                </div>
                <div style="width: 100%; display: flex; justify-content: flex-end; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary"><i class="ri-add-line"></i> Ajouter au stock</button>
                </div>
            </form>
        </div>

        <div class="table-container animate-fade" style="animation-delay: 0.2s;">
            <div class="table-header">
                <h2>Inventaire actuel</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom du produit</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Quantité en stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($produits as $p): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($p['id']) ?></td>
                        <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
                        <td><?= htmlspecialchars($p['categorie']) ?></td>
                        <td><?= number_format($p['prix'], 2) ?> €</td>
                        <td>
                            <?php if($p['quantite'] <= 3): ?>
                                <span style="color: var(--danger); font-weight: 600;"><i class="ri-alert-line"></i> <?= htmlspecialchars($p['quantite']) ?></span>
                            <?php else: ?>
                                <?= htmlspecialchars($p['quantite']) ?>
                            <?php endif; ?>
                        </td>
                        <td class="actions">
                            <a href="edit_stock.php?id=<?= $p['id'] ?>" class="btn-icon" style="color: var(--primary); border-color: var(--primary); margin-right: 0.5rem;">
                                <i class="ri-edit-line"></i>
                            </a>
                            <a href="stock.php?delete=<?= $p['id'] ?>" class="btn-icon" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');" style="color: var(--danger); border-color: var(--danger);">
                                <i class="ri-delete-bin-line"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($produits)): ?>
                    <tr><td colspan="6" style="text-align: center;">Le stock est vide.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
