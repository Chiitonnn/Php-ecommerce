<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /php_exam/login.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $new_quantity = intval($_POST['quantity']);
    
    if ($new_quantity > 0) {
        $stmt = $mysqli->prepare("UPDATE Cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("iii", $new_quantity, $cart_id, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
        $success = "Quantité mise à jour.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $cart_id = intval($_POST['cart_id']);
    $stmt = $mysqli->prepare("DELETE FROM Cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();
    $success = "Article retiré du panier.";
}

$stmt = $mysqli->prepare("SELECT Cart.id as cart_id, Cart.quantity, Article.id as article_id, Article.name, Article.price, Article.image_url 
                          FROM Cart 
                          JOIN Article ON Cart.article_id = Article.id 
                          WHERE Cart.user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

$stmt = $mysqli->prepare("SELECT balance FROM User WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();
?>

<div class="container" style="margin-top: 3rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 2rem;">Mon Panier 🛒</h1>
    
    <?php if ($success): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    
    <?php if (empty($cart_items)): ?>
        <div style="text-align: center; padding: 4rem 2rem; background: var(--surface); border-radius: var(--radius-lg); border: 2px dashed var(--border);">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
            <h3 style="margin-bottom: 1rem;">Votre panier est vide</h3>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Découvrez nos kayaks et ajoutez-en à votre panier !</p>
            <a href="/php_exam/index.php" class="btn btn-primary">Voir les kayaks</a>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 1rem;">
                                            <?php if ($item['image_url']): ?>
                                                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm);">
                                            <?php else: ?>
                                                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #0ea5e9, #3b82f6); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">🛶</div>
                                            <?php endif; ?>
                                            <a href="/php_exam/detail.php?id=<?= $item['article_id'] ?>" style="font-weight: 600; color: var(--text-main);"><?= htmlspecialchars($item['name']) ?></a>
                                        </div>
                                    </td>
                                    <td><?= number_format($item['price'], 2) ?> €</td>
                                    <td>
                                        <form method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                                            <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" style="width: 70px; padding: 0.5rem; border: 2px solid var(--border); border-radius: var(--radius-sm);">
                                            <button type="submit" name="update_quantity" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.9rem;">✓</button>
                                        </form>
                                    </td>
                                    <td style="font-weight: 700; color: var(--primary);"><?= number_format($item['price'] * $item['quantity'], 2) ?> €</td>
                                    <td>
                                        <form method="POST">
                                            <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                            <button type="submit" name="remove_item" class="btn" style="background-color: #dc2626; color: white; padding: 0.5rem 1rem; font-size: 0.9rem;">Retirer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div>
                <div style="background: var(--surface); padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border); position: sticky; top: 100px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 1.5rem;">Récapitulatif</h3>
                    
                    <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span>Sous-total:</span>
                            <span><?= number_format($total, 2) ?> €</span>
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; font-size: 1.5rem; font-weight: 800; margin-bottom: 1.5rem; color: var(--primary);">
                        <span>Total:</span>
                        <span><?= number_format($total, 2) ?> €</span>
                    </div>
                    
                    <div style="background-color: #f1f5f9; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem;">
                        <div style="font-size: 0.9em; color: var(--text-muted);">Votre solde:</div>
                        <div style="font-size: 1.25rem; font-weight: 700;"><?= number_format($user['balance'], 2) ?> €</div>
                    </div>
                    
                    <?php if ($total > $user['balance']): ?>
                        <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.9em;">
                            Solde insuffisant. <a href="/php_exam/account.php" style="color: #991b1b; font-weight: 700; text-decoration: underline;">Ajouter des fonds</a>
                        </div>
                        <button class="btn btn-outline" style="width: 100%; padding: 1rem; cursor: not-allowed;" disabled>Passer commande</button>
                    <?php else: ?>
                        <a href="/php_exam/cart_validate.php" class="btn btn-accent" style="width: 100%; padding: 1rem; font-size: 1.1rem; display: block; text-align: center;">Passer commande</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
