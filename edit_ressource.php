<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ressources.php");
    exit;
}

// Fetch the existing resource
$stmt = $pdo->prepare("SELECT * FROM ressource WHERE id = ?");
$stmt->execute([$id]);
$ressource = $stmt->fetch();

if (!$ressource) {
    header("Location: ressources.php");
    exit;
}

// Handle the update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $type_laine = $_POST['type_laine'] ?? '';
    $couleur = $_POST['couleur'] ?? '';
    $quantite_disponible = $_POST['quantite_disponible'] ?? 0;
    $fournisseur = $_POST['fournisseur'] ?? '';

    if (!empty($type_laine) && !empty($couleur)) {
        $updateStmt = $pdo->prepare("UPDATE ressource SET type_laine = ?, couleur = ?, quantite_disponible = ?, fournisseur = ? WHERE id = ?");
        $updateStmt->execute([$type_laine, $couleur, $quantite_disponible, $fournisseur, $id]);
        header("Location: ressources.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amal - Modifier Matière</title>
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
            <h1>Modifier Matière (Laine)</h1>
            <div class="user-profile">
                <span style="color: var(--text-light); font-weight: 500;">Bonjour, Amal</span>
                <img src="https://ui-avatars.com/api/?name=Amal&background=e6ccce&color=9d4e5a" alt="Profil">
            </div>
        </header>

        <div class="table-container animate-fade">
            <div class="table-header">
                <h2>Édition : <?= htmlspecialchars($ressource['type_laine']) ?> - <?= htmlspecialchars($ressource['couleur']) ?></h2>
            </div>
            <form action="edit_ressource.php?id=<?= $id ?>" method="POST">
                <input type="hidden" name="action" value="edit">
                <div class="form-group">
                    <label for="type_laine">Type de laine</label>
                    <input type="text" id="type_laine" name="type_laine" required value="<?= htmlspecialchars($ressource['type_laine']) ?>">
                </div>
                <div class="form-group">
                    <label for="couleur">Couleur</label>
                    <input type="text" id="couleur" name="couleur" required value="<?= htmlspecialchars($ressource['couleur']) ?>">
                </div>
                <div class="form-group">
                    <label for="quantite_disponible">Quantité (kg)</label>
                    <input type="number" id="quantite_disponible" name="quantite_disponible" step="0.1" min="0" required value="<?= htmlspecialchars($ressource['quantite_disponible']) ?>">
                </div>
                <div class="form-group">
                    <label for="fournisseur">Fournisseur</label>
                    <input type="text" id="fournisseur" name="fournisseur" value="<?= htmlspecialchars($ressource['fournisseur']) ?>">
                </div>
                <div style="width: 100%; display: flex; justify-content: flex-end; margin-top: 1rem; gap: 1rem;">
                    <a href="ressources.php" class="btn" style="background: var(--bg-color); color: var(--text); border: 1px solid #ddd;">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="ri-save-line"></i> Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
