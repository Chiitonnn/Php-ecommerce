<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /php_exam/index.php");
    exit();
}

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_article'])) {
    $article_id = intval($_POST['article_id']);
    $stmt = $mysqli->prepare("DELETE FROM Article WHERE id = ?");
    $stmt->bind_param("i", $article_id);
    if ($stmt->execute()) {
        $success = "Article supprimé.";
    }
    $stmt->close();
}

$result = $mysqli->query("SELECT Article.*, User.username as author FROM Article JOIN User ON Article.author_id = User.id ORDER BY publication_date DESC");
$articles = $result->fetch_all(MYSQLI_ASSOC);
?>

<div class="container" style="margin-top: 3rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem;">Gestion des Articles</h1>
        <a href="/php_exam/admin/index.php" class="btn btn-outline">← Retour au Dashboard</a>
    </div>
    
    <?php if ($success): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Auteur</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?= $article['id'] ?></td>
                        <td><strong><?= htmlspecialchars($article['name']) ?></strong></td>
                        <td style="color: var(--primary); font-weight: 700;"><?= number_format($article['price'], 2) ?> €</td>
                        <td><?= htmlspecialchars($article['author']) ?></td>
                        <td><?= date('d/m/Y', strtotime($article['publication_date'])) ?></td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="/php_exam/detail.php?id=<?= $article['id'] ?>" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Voir</a>
                                <a href="/php_exam/edit.php?id=<?= $article['id'] ?>" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Modifier</a>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                                    <button type="submit" name="delete_article" class="btn" style="background-color: #dc2626; color: white; padding: 0.5rem 1rem; font-size: 0.9rem;" onclick="return confirm('Supprimer cet article ?');">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
