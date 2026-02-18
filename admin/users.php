<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /php_exam/index.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $user_id = intval($_POST['user_id']);
    
    if ($user_id != $_SESSION['user_id']) {
        $stmt = $mysqli->prepare("DELETE FROM User WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            $success = "Utilisateur supprimé.";
        }
        $stmt->close();
    } else {
        $error = "Vous ne pouvez pas supprimer votre propre compte.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    $user_id = intval($_POST['user_id']);
    $new_role = $_POST['role'];
    
    if (in_array($new_role, ['user', 'admin'])) {
        $stmt = $mysqli->prepare("UPDATE User SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $new_role, $user_id);
        if ($stmt->execute()) {
            $success = "Rôle mis à jour.";
        }
        $stmt->close();
    }
}

$result = $mysqli->query("SELECT * FROM User ORDER BY id DESC");
$users = $result->fetch_all(MYSQLI_ASSOC);
?>

<div class="container" style="margin-top: 3rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem;">Gestion des Utilisateurs</h1>
        <a href="/php_exam/admin/index.php" class="btn btn-outline">← Retour au Dashboard</a>
    </div>
    
    <?php if ($success): ?>
        <div style="background-color: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #10b981;">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border-left: 4px solid #dc2626;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Solde</th>
                    <th>Rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= number_format($user['balance'], 2) ?> €</td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <select name="role" onchange="this.form.submit()" style="padding: 0.5rem; border: 2px solid var(--border); border-radius: var(--radius-sm);">
                                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <input type="hidden" name="update_role" value="1">
                            </form>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="/php_exam/account.php?id=<?= $user['id'] ?>" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Voir</a>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                        <button type="submit" name="delete_user" class="btn" style="background-color: #dc2626; color: white; padding: 0.5rem 1rem; font-size: 0.9rem;" onclick="return confirm('Supprimer cet utilisateur ?');">Supprimer</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
