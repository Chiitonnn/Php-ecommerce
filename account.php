<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$view_user_id = intval($_GET['id'] ?? $_SESSION['user_id'] ?? 0);

if ($view_user_id <= 0) {
    header("Location: /php_exam/login.php");
    exit();
}

$stmt = $mysqli->prepare("SELECT id, username, email, balance, role, profile_picture FROM User WHERE id = ?");
$stmt->bind_param("i", $view_user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='container'><p>Utilisateur introuvable.</p></div>";
    require_once 'includes/footer.php';
    exit();
}

$view_user = $result->fetch_assoc();
$stmt->close();

$is_own_account = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $view_user_id);

$success = '';
$error = '';

if ($is_own_account && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $new_email = trim($_POST['email'] ?? '');
    $new_password = $_POST['password'] ?? '';
    $new_picture = trim($_POST['profile_picture'] ?? '');
    
    if (!empty($new_email) && filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_BCRYPT);
            $stmt = $mysqli->prepare("UPDATE User SET email = ?, password = ?, profile_picture = ? WHERE id = ?");
            $stmt->bind_param("sssi", $new_email, $hashed, $new_picture, $_SESSION['user_id']);
        } else {
            $stmt = $mysqli->prepare("UPDATE User SET email = ?, profile_picture = ? WHERE id = ?");
            $stmt->bind_param("ssi", $new_email, $new_picture, $_SESSION['user_id']);
        }
        
        if ($stmt->execute()) {
            $success = "Profil mis à jour !";
            $view_user['email'] = $new_email;
            $view_user['profile_picture'] = $new_picture;
            $_SESSION['email'] = $new_email;
        }
        $stmt->close();
    }
}

if ($is_own_account && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_funds'])) {
    $amount = floatval($_POST['amount'] ?? 0);
    
    if ($amount > 0) {
        $new_balance = $view_user['balance'] + $amount;
        $stmt = $mysqli->prepare("UPDATE User SET balance = ? WHERE id = ?");
        $stmt->bind_param("di", $new_balance, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $success = "Fonds ajoutés avec succès !";
            $view_user['balance'] = $new_balance;
        }
        $stmt->close();
    }
}

$stmt = $mysqli->prepare("SELECT * FROM Article WHERE author_id = ? ORDER BY publication_date DESC");
$stmt->bind_param("i", $view_user_id);
$stmt->execute();
$articles_result = $stmt->get_result();
$articles = $articles_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$invoices = [];
$purchased_items = [];
if ($is_own_account) {
    $stmt = $mysqli->prepare("SELECT * FROM Invoice WHERE user_id = ? ORDER BY transaction_date DESC");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $invoices_result = $stmt->get_result();
    $invoices = $invoices_result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    $stmt = $mysqli->prepare("
        SELECT ii.article_name, ii.quantity, ii.price_at_purchase, i.transaction_date, ii.article_id
        FROM InvoiceItem ii
        JOIN Invoice i ON ii.invoice_id = i.id
        WHERE i.user_id = ?
        ORDER BY i.transaction_date DESC
    ");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $purchased_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<div class="container" style="margin-top: 3rem;">
    <div style="background: var(--surface); padding: 2.5rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); border: 1px solid var(--border); margin-bottom: 3rem;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <?php if (!empty($view_user['profile_picture'])): ?>
                    <img src="<?= htmlspecialchars($view_user['profile_picture']) ?>" alt="Avatar" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary);">
                <?php else: ?>
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #0ea5e9, #3b82f6); display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: 700;">
                        <?= strtoupper(substr($view_user['username'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <div>
                    <h1 style="font-size: 2rem; margin-bottom: 0.25rem;"><?= htmlspecialchars($view_user['username']) ?></h1>
                    <p style="color: var(--text-muted);"><?= htmlspecialchars($view_user['email']) ?></p>
                    <?php if ($view_user['role'] === 'admin'): ?>
                        <span style="background-color: #f97316; color: white; padding: 0.25rem 0.75rem; border-radius: var(--radius-sm); font-size: 0.85em; font-weight: 600;">Admin</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($is_own_account): ?>
                <div style="text-align: right;">
                    <div style="font-size: 0.9em; color: var(--text-muted);">Solde actuel</div>
                    <div style="font-size: 2rem; font-weight: 800; color: var(--primary);"><?= number_format($view_user['balance'], 2) ?> €</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if ($success): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($is_own_account): ?>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 3rem;">
            <div style="background: var(--surface); padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); border: 1px solid var(--border);">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Modifier mon profil</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($view_user['email']) ?>">
                    </div>
                    <div class="form-group">
                        <label for="password">Nouveau mot de passe</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Laissez vide pour ne pas changer">
                    </div>
                    <div class="form-group">
                        <label for="profile_picture">URL de la photo de profil</label>
                        <input type="url" id="profile_picture" name="profile_picture" class="form-control" placeholder="https://example.com/photo.jpg" value="<?= htmlspecialchars($view_user['profile_picture'] ?? '') ?>">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary" style="width: 100%;">Mettre à jour</button>
                </form>
            </div>
            
            <div style="background: var(--surface); padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); border: 1px solid var(--border);">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.5rem;">Ajouter des fonds</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="amount">Montant (€)</label>
                        <input type="number" id="amount" name="amount" class="form-control" step="0.01" min="0" placeholder="100.00">
                    </div>
                    <button type="submit" name="add_funds" class="btn btn-accent" style="width: 100%;">Ajouter</button>
                </form>
            </div>
        </div>

        <?php if (!empty($purchased_items)): ?>
        <div style="margin-bottom: 3rem;">
            <h2 style="font-size: 2rem; margin-bottom: 1.5rem;">Articles achetés</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Article</th>
                            <th>Quantité</th>
                            <th>Prix unitaire</th>
                            <th>Date</th>
                            <th>Lien</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($purchased_items as $item): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($item['article_name']) ?></strong></td>
                                <td><?= $item['quantity'] ?></td>
                                <td style="color: var(--primary); font-weight: 700;"><?= number_format($item['price_at_purchase'], 2) ?> €</td>
                                <td><?= date('d/m/Y', strtotime($item['transaction_date'])) ?></td>
                                <td>
                                    <?php if ($item['article_id']): ?>
                                        <a href="/php_exam/detail.php?id=<?= $item['article_id'] ?>" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.85rem;">Voir</a>
                                    <?php else: ?>
                                        <span style="color: var(--text-muted); font-size: 0.85rem;">Supprimé</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <div style="margin-bottom: 3rem;">
            <h2 style="font-size: 2rem; margin-bottom: 1.5rem;">Mes Factures</h2>
            <?php if (empty($invoices)): ?>
                <p style="color: var(--text-muted);">Aucune facture pour le moment.</p>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Adresse</th>
                                <th>Ville</th>
                                <th>Code Postal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($invoices as $invoice): ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($invoice['transaction_date'])) ?></td>
                                    <td style="font-weight: 700; color: var(--primary);"><?= number_format($invoice['amount'], 2) ?> €</td>
                                    <td><?= htmlspecialchars($invoice['billing_address']) ?></td>
                                    <td><?= htmlspecialchars($invoice['billing_city']) ?></td>
                                    <td><?= htmlspecialchars($invoice['billing_zip']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <div>
        <h2 style="font-size: 2rem; margin-bottom: 1.5rem;"><?= $is_own_account ? 'Mes Articles' : 'Articles de ' . htmlspecialchars($view_user['username']) ?></h2>
        
        <?php if (empty($articles)): ?>
            <p style="color: var(--text-muted);">Aucun article publié.</p>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($articles as $article): ?>
                    <div class="card">
                        <?php if($article['image_url']): ?>
                            <img src="<?= htmlspecialchars($article['image_url']) ?>" alt="<?= htmlspecialchars($article['name']) ?>" class="card-img-top">
                        <?php else: ?>
                            <div style="width: 100%; height: 240px; background: linear-gradient(135deg, #0ea5e9 0%, #3b82f6 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">🛶</div>
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h3 class="card-title"><?= htmlspecialchars($article['name']) ?></h3>
                            <p style="color: var(--text-muted); font-size: 0.95em; margin-bottom: 1rem;">
                                <?= substr(htmlspecialchars($article['description']), 0, 100) ?>...
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span class="card-price"><?= number_format($article['price'], 2) ?> €</span>
                                <a href="/php_exam/detail.php?id=<?= $article['id'] ?>" class="btn btn-primary">Voir</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
