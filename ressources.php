<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $type_laine = $_POST['type_laine'] ?? '';
    $couleur = $_POST['couleur'] ?? '';
    $quantite_disponible = $_POST['quantite_disponible'] ?? 0;
    $fournisseur = $_POST['fournisseur'] ?? '';

    if (!empty($type_laine) && !empty($couleur)) {
        $stmt = $pdo->prepare("INSERT INTO ressource (type_laine, couleur, quantite_disponible, fournisseur) VALUES (?, ?, ?, ?)");
        $stmt->execute([$type_laine, $couleur, $quantite_disponible, $fournisseur]);
        header("Location: ressources.php");
        exit;
    }
}

// Mise à jour rapide de la quantité
if (isset($_POST['action']) && $_POST['action'] === 'update_qty') {
    $id = $_POST['id'];
    $new_qty = $_POST['new_qty'];
    $stmt = $pdo->prepare("UPDATE ressource SET quantite_disponible = ? WHERE id = ?");
    $stmt->execute([$new_qty, $id]);
    header("Location: ressources.php");
    exit;
}

// Suppression
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM ressource WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: ressources.php");
    exit;
}

$ressources = $pdo->query("SELECT * FROM ressource ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amal - Ressources Laine</title>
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
            <li><a href="ressources.php" class="active"><i class="ri-leaf-line"></i> Matières (Laine)</a></li>
            <li><a href="commandes.php"><i class="ri-shopping-cart-2-line"></i> Commandes</a></li>
            <li style="margin-top: auto;"><a href="logout.php" style="color: var(--danger);"><i class="ri-logout-box-r-line"></i> Déconnexion</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header>
            <h1>Gestion des Matières (Laine)</h1>
            <div class="user-profile">
                <span style="color: var(--text-light); font-weight: 500;">Bonjour, Amal</span>
                <img src="https://ui-avatars.com/api/?name=Amal&background=e6ccce&color=9d4e5a" alt="Profil">
            </div>
        </header>

        <div class="table-container animate-fade">
            <div class="table-header">
                <h2>Ajouter un lot de laine</h2>
            </div>
            <form action="ressources.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="type_laine">Type de laine</label>
                    <input type="text" id="type_laine" name="type_laine" required placeholder="Ex: Mérinos, Alpaga...">
                </div>
                <div class="form-group">
                    <label for="couleur">Couleur</label>
                    <input type="text" id="couleur" name="couleur" required placeholder="Ex: Beige pastel">
                </div>
                <div class="form-group">
                    <label for="quantite_disponible">Quantité (kg)</label>
                    <input type="number" id="quantite_disponible" name="quantite_disponible" step="0.1" min="0" required placeholder="Ex: 5.5">
                </div>
                <div class="form-group">
                    <label for="fournisseur">Fournisseur</label>
                    <input type="text" id="fournisseur" name="fournisseur" placeholder="Ex: Filature du Nord">
                </div>
                <div style="width: 100%; display: flex; justify-content: flex-end; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary"><i class="ri-add-line"></i> Ajouter au stock de matières</button>
                </div>
            </form>
        </div>

        <div class="table-container animate-fade" style="animation-delay: 0.2s;">
            <div class="table-header">
                <h2>Stock de laine actuel</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type de Laine</th>
                        <th>Couleur</th>
                        <th>Fournisseur</th>
                        <th>Quantité dispo (kg)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($ressources as $res): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($res['id']) ?></td>
                        <td><strong><?= htmlspecialchars($res['type_laine']) ?></strong></td>
                        <td><?= htmlspecialchars($res['couleur']) ?></td>
                        <td><?= htmlspecialchars($res['fournisseur']) ?: '<em style="color:#aaa;">Non renseigné</em>' ?></td>
                        <td>
                            <form action="ressources.php" method="POST" style="display: flex; gap: 0.5rem; margin: 0; align-items: center;">
                                <input type="hidden" name="action" value="update_qty">
                                <input type="hidden" name="id" value="<?= $res['id'] ?>">
                                <input type="number" name="new_qty" value="<?= $res['quantite_disponible'] ?>" step="0.1" min="0" style="width: 80px; padding: 0.3rem; border: 1px solid var(--border); border-radius: 4px;">
                                <button type="submit" class="btn-icon" title="Mettre à jour" style="background: var(--success); color: white; border: none;"><i class="ri-check-line"></i></button>
                            </form>
                        </td>
                        <td class="actions">
                            <a href="edit_ressource.php?id=<?= $res['id'] ?>" class="btn-icon" style="color: var(--primary); border-color: var(--primary); margin-right: 0.5rem;">
                                <i class="ri-edit-line"></i>
                            </a>
                            <a href="ressources.php?delete=<?= $res['id'] ?>" class="btn-icon" onclick="return confirm('Supprimer cette ressource ?');" style="color: var(--danger); border-color: var(--danger);">
                                <i class="ri-delete-bin-line"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($ressources)): ?>
                    <tr><td colspan="6" style="text-align: center;">Aucune matière en stock.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
