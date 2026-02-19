<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$article_id = intval($_GET['id'] ?? 0);

if ($article_id <= 0) {
    header("Location: /php_exam/index.php");
    exit();
}

$stmt = $mysqli->prepare("SELECT Article.*, User.username as author, User.id as author_id, Stock.quantity 
                          FROM Article 
                          JOIN User ON Article.author_id = User.id 
                          LEFT JOIN Stock ON Stock.article_id = Article.id 
                          WHERE Article.id = ?");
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

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /php_exam/login.php");
        exit();
    }
    
    $quantity = intval($_POST['quantity'] ?? 1);
    $stock = intval($article['quantity'] ?? PHP_INT_MAX);

    $stmt_cart = $mysqli->prepare("SELECT id, quantity FROM Cart WHERE user_id = ? AND article_id = ?");
    $stmt_cart->bind_param("ii", $_SESSION['user_id'], $article_id);
    $stmt_cart->execute();
    $cart_result = $stmt_cart->get_result();
    $already_in_cart = $cart_result->num_rows > 0 ? $cart_result->fetch_assoc() : null;
    $stmt_cart->close();

    $total_in_cart = $already_in_cart ? $already_in_cart['quantity'] + $quantity : $quantity;

    if ($article['quantity'] !== null && $total_in_cart > $stock) {
        $error = "Stock insuffisant. Il ne reste que $stock article(s) disponible(s).";
    } elseif ($quantity <= 0) {
        $error = "La quantité doit être supérieure à 0.";
    } else {
        if ($already_in_cart) {
            $new_quantity = $already_in_cart['quantity'] + $quantity;
            $stmt_update = $mysqli->prepare("UPDATE Cart SET quantity = ? WHERE id = ?");
            $stmt_update->bind_param("ii", $new_quantity, $already_in_cart['id']);
            $stmt_update->execute();
            $stmt_update->close();
            $success = "Quantité mise à jour dans le panier !";
        } else {
            $stmt_insert = $mysqli->prepare("INSERT INTO Cart (user_id, article_id, quantity) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("iii", $_SESSION['user_id'], $article_id, $quantity);
            $stmt_insert->execute();
            $stmt_insert->close();
            $success = "Ajouté au panier !";
        }
    }
}
?>

<div class="container" style="margin-top: 3rem;">
    <?php if ($success): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
            <?= htmlspecialchars($success) ?> <a href="/php_exam/cart.php" style="color: #065f46; font-weight: 700; text-decoration: underline;">Voir le panier</a>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #dc2626;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start;">
        <div>
            <?php if($article['image_url']): ?>
                <img src="<?= htmlspecialchars($article['image_url']) ?>" alt="<?= htmlspecialchars($article['name']) ?>" style="width: 100%; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            <?php else: ?>
                <div style="width: 100%; aspect-ratio: 1; background: linear-gradient(135deg, #0ea5e9 0%, #3b82f6 100%); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; color: white; font-size: 6rem;">🛶</div>
            <?php endif; ?>
        </div>
        
        <div>
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;"><?= htmlspecialchars($article['name']) ?></h1>
            
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 2px solid var(--border);">
                <span style="font-size: 2.5rem; font-weight: 800; color: var(--primary);"><?= number_format($article['price'], 2) ?> €</span>
                <?php if ($article['quantity'] !== null): ?>
                    <?php $stock_qty = intval($article['quantity']); ?>
                    <span style="background-color: <?= $stock_qty > 0 ? '#dbeafe' : '#fee2e2' ?>; color: <?= $stock_qty > 0 ? '#1e40af' : '#991b1b' ?>; padding: 0.5rem 1rem; border-radius: var(--radius-sm); font-weight: 600;">
                        <?= $stock_qty > 0 ? "Stock : $stock_qty" : 'Rupture de stock' ?>
                    </span>
                <?php endif; ?>
            </div>
            
            <div style="margin-bottom: 2rem;">
                <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem;">Description</h3>
                <p style="color: var(--text-muted); line-height: 1.8;"><?= nl2br(htmlspecialchars($article['description'])) ?></p>
            </div>
            
            <div style="background-color: #f1f5f9; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 2rem;">
                <strong>Vendeur:</strong> <a href="/php_exam/account.php?id=<?= $article['author_id'] ?>" style="color: var(--primary); font-weight: 600;"><?= htmlspecialchars($article['author']) ?></a>
            </div>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['user_id'] == $article['author_id'] || (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')): ?>
                    <a href="/php_exam/edit.php?id=<?= $article['id'] ?>" class="btn btn-outline" style="width: 100%; padding: 1rem; font-size: 1.1rem; margin-bottom: 1rem;">Modifier cet article</a>
                <?php elseif ($article['quantity'] !== null && intval($article['quantity']) <= 0): ?>
                    <button class="btn btn-outline" style="width: 100%; padding: 1rem; cursor: not-allowed;" disabled>Rupture de stock</button>
                <?php else: ?>
                    <form method="POST">
                        <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 1rem;">
                            <label for="quantity" style="font-weight: 600;">Quantité:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1"
                                <?php if ($article['quantity'] !== null): ?>max="<?= intval($article['quantity']) ?>"<?php endif; ?>
                                class="form-control" style="width: 100px;">
                        </div>
                        <button type="submit" name="add_to_cart" class="btn btn-accent" style="width: 100%; padding: 1rem; font-size: 1.1rem;">🛒 Ajouter au Panier</button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <a href="/php_exam/login.php" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">Se connecter pour acheter</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
