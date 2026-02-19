<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /php_exam/login.php");
    exit();
}

$stmt = $mysqli->prepare("SELECT Cart.id as cart_id, Cart.quantity, Article.id as article_id, Article.name, Article.price 
                          FROM Cart 
                          JOIN Article ON Cart.article_id = Article.id 
                          WHERE Cart.user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

if (empty($cart_items)) {
    header("Location: /php_exam/cart.php");
    exit();
}

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

$stmt = $mysqli->prepare("SELECT balance, email FROM User WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

if ($total > $user['balance']) {
    header("Location: /php_exam/cart.php");
    exit();
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $zip = trim($_POST['zip'] ?? '');
    
    if (empty($address) || empty($city) || empty($zip)) {
        $error = "Tous les champs sont requis.";
    } else {
        $mysqli->begin_transaction();
        
        try {
            $stmt = $mysqli->prepare("INSERT INTO Invoice (user_id, amount, billing_address, billing_city, billing_zip) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("idsss", $_SESSION['user_id'], $total, $address, $city, $zip);
            $stmt->execute();
            $invoice_id = $stmt->insert_id;
            $stmt->close();
            
            foreach ($cart_items as $item) {
                $stmt = $mysqli->prepare("INSERT INTO InvoiceItem (invoice_id, article_id, article_name, quantity, price_at_purchase) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iisid", $invoice_id, $item['article_id'], $item['name'], $item['quantity'], $item['price']);
                $stmt->execute();
                $stmt->close();
                
                $stmt = $mysqli->prepare("UPDATE Stock SET quantity = MAX(0, quantity - ?) WHERE article_id = ?");
                $stmt->bind_param("ii", $item['quantity'], $item['article_id']);
                $stmt->execute();
                $stmt->close();
            }
            
            $new_balance = $user['balance'] - $total;
            $stmt = $mysqli->prepare("UPDATE User SET balance = ? WHERE id = ?");
            $stmt->bind_param("di", $new_balance, $_SESSION['user_id']);
            $stmt->execute();
            $stmt->close();
            
            $stmt = $mysqli->prepare("DELETE FROM Cart WHERE user_id = ?");
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $stmt->close();
            
            $mysqli->commit();
            $success = true;
            
        } catch (Exception $e) {
            $mysqli->rollback();
            $error = "Erreur lors de la validation de la commande.";
        }
    }
}
?>

<?php if ($success): ?>
    <div class="container" style="margin-top: 3rem; max-width: 700px;">
        <div style="text-align: center; background: var(--surface); padding: 3rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border);">
            <div style="font-size: 5rem; margin-bottom: 1rem;">✅</div>
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: #10b981;">Commande validée !</h1>
            <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 2rem;">Merci pour votre achat. Votre facture a été générée.</p>
            
            <div style="background-color: #f1f5f9; padding: 1.5rem; border-radius: var(--radius-sm); margin-bottom: 2rem; text-align: left;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span>Montant total:</span>
                    <strong><?= number_format($total, 2) ?> €</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Nouveau solde:</span>
                    <strong><?= number_format($user['balance'] - $total, 2) ?> €</strong>
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="/php_exam/index.php" class="btn btn-primary">Retour à l'accueil</a>
                <a href="/php_exam/account.php" class="btn btn-outline">Voir mes factures</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="container" style="margin-top: 3rem; max-width: 700px;">
        <h1 style="font-size: 2.5rem; margin-bottom: 2rem; text-align: center;">Validation de la commande</h1>
        
        <?php if ($error): ?>
            <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #dc2626;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <div style="background: var(--surface); padding: 2.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border);">
            <div style="background-color: #f1f5f9; padding: 1.5rem; border-radius: var(--radius-sm); margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1rem;">Récapitulatif</h3>
                <?php foreach ($cart_items as $item): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.95em;">
                        <span><?= htmlspecialchars($item['name']) ?> x<?= $item['quantity'] ?></span>
                        <span><?= number_format($item['price'] * $item['quantity'], 2) ?> €</span>
                    </div>
                <?php endforeach; ?>
                <div style="border-top: 2px solid var(--border); margin-top: 1rem; padding-top: 1rem; display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 800; color: var(--primary);">
                    <span>Total:</span>
                    <span><?= number_format($total, 2) ?> €</span>
                </div>
            </div>
            
            <form method="POST">
                <h3 style="margin-bottom: 1rem;">Informations de facturation</h3>
                
                <div class="form-group">
                    <label for="address">Adresse *</label>
                    <input type="text" id="address" name="address" class="form-control" required value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="city">Ville *</label>
                    <input type="text" id="city" name="city" class="form-control" required value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="zip">Code postal *</label>
                    <input type="text" id="zip" name="zip" class="form-control" required value="<?= htmlspecialchars($_POST['zip'] ?? '') ?>">
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <a href="/php_exam/cart.php" class="btn btn-outline" style="flex: 1; padding: 1rem; text-align: center;">Retour au panier</a>
                    <button type="submit" class="btn btn-accent" style="flex: 1; padding: 1rem; font-size: 1.1rem;">Valider la commande</button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
