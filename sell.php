<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /php_exam/login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $image_url = trim($_POST['image_url'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    
    if (empty($name) || empty($description) || $price <= 0) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO Article (name, description, price, author_id, image_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $name, $description, $price, $_SESSION['user_id'], $image_url);
        
        if ($stmt->execute()) {
            $article_id = $stmt->insert_id;
            
            $stmt_stock = $mysqli->prepare("INSERT INTO Stock (article_id, quantity) VALUES (?, ?)");
            $stmt_stock->bind_param("ii", $article_id, $quantity);
            $stmt_stock->execute();
            $stmt_stock->close();
            
            $success = "Votre kayak a été mis en vente avec succès !";
            
            header("refresh:2;url=/php_exam/index.php");
        } else {
            $error = "Erreur lors de la création de l'article.";
        }
        $stmt->close();
    }
}
?>

<div class="container" style="max-width: 800px; margin-top: 3rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 2rem; text-align: center;">Vendre un Kayak</h1>
    
    <?php if ($error): ?>
        <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #dc2626;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
            <?= htmlspecialchars($success) ?> Redirection...
        </div>
    <?php endif; ?>
    
    <div style="background: var(--surface); padding: 2.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border);">
        <form method="POST">
            <div class="form-group">
                <label for="name">Nom du Kayak *</label>
                <input type="text" id="name" name="name" class="form-control" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" class="form-control" rows="5" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Prix (€) *</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" required value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="quantity">Quantité en stock</label>
                <input type="number" id="quantity" name="quantity" class="form-control" min="0" value="<?= htmlspecialchars($_POST['quantity'] ?? '1') ?>">
            </div>
            
            <div class="form-group">
                <label for="image_url">URL de l'image</label>
                <input type="url" id="image_url" name="image_url" class="form-control" placeholder="https://example.com/kayak.jpg" value="<?= htmlspecialchars($_POST['image_url'] ?? '') ?>">
                <small style="color: var(--text-muted); font-size: 0.85em;">Laissez vide pour utiliser l'image par défaut</small>
            </div>
            
            <button type="submit" class="btn btn-accent" style="width: 100%; padding: 1rem; font-size: 1.1rem;">Publier l'annonce</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
