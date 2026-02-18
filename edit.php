<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /php_exam/login.php");
    exit();
}

$article_id = intval($_GET['id'] ?? 0);

if ($article_id <= 0) {
    header("Location: /php_exam/index.php");
    exit();
}

$stmt = $mysqli->prepare("SELECT * FROM Article WHERE id = ?");
$stmt->bind_param("i", $article_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='container'><p>Article introuvable.</p></div>";
    require_once 'includes/footer.php';
    exit();
}

$article = $result->fetch_assoc();
$stmt->close();

$is_owner = ($article['author_id'] == $_SESSION['user_id']);
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

if (!$is_owner && !$is_admin) {
    echo "<div class='container'><p>Vous n'avez pas la permission de modifier cet article.</p></div>";
    require_once 'includes/footer.php';
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $stmt = $mysqli->prepare("DELETE FROM Article WHERE id = ?");
    $stmt->bind_param("i", $article_id);
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: /php_exam/index.php");
        exit();
    } else {
        $error = "Erreur lors de la suppression.";
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $image_url = trim($_POST['image_url'] ?? '');
    
    if (empty($name) || empty($description) || $price <= 0) {
        $error = "Tous les champs obligatoires doivent être remplis.";
    } else {
        $stmt = $mysqli->prepare("UPDATE Article SET name = ?, description = ?, price = ?, image_url = ? WHERE id = ?");
        $stmt->bind_param("ssdsi", $name, $description, $price, $image_url, $article_id);
        
        if ($stmt->execute()) {
            $success = "Article mis à jour avec succès !";
            $article['name'] = $name;
            $article['description'] = $description;
            $article['price'] = $price;
            $article['image_url'] = $image_url;
        } else {
            $error = "Erreur lors de la mise à jour.";
        }
        $stmt->close();
    }
}
?>

<div class="container" style="max-width: 800px; margin-top: 3rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 2rem; text-align: center;">Modifier l'article</h1>
    
    <?php if ($error): ?>
        <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #dc2626;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    
    <div style="background: var(--surface); padding: 2.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border);">
        <form method="POST">
            <div class="form-group">
                <label for="name">Nom du Kayak *</label>
                <input type="text" id="name" name="name" class="form-control" required value="<?= htmlspecialchars($article['name']) ?>">
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" class="form-control" rows="5" required><?= htmlspecialchars($article['description']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Prix (€) *</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" required value="<?= htmlspecialchars($article['price']) ?>">
            </div>
            
            <div class="form-group">
                <label for="image_url">URL de l'image</label>
                <input type="url" id="image_url" name="image_url" class="form-control" value="<?= htmlspecialchars($article['image_url']) ?>">
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" name="update" class="btn btn-primary" style="flex: 1; padding: 1rem; font-size: 1.1rem;">Mettre à jour</button>
                <button type="submit" name="delete" class="btn" style="flex: 1; padding: 1rem; font-size: 1.1rem; background-color: #dc2626; color: white;" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">Supprimer</button>
            </div>
        </form>
        
        <div style="margin-top: 1.5rem; text-align: center;">
            <a href="/php_exam/detail.php?id=<?= $article_id ?>" style="color: var(--text-muted);">← Retour à l'article</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
