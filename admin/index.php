<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /php_exam/index.php");
    exit();
}

$stmt = $mysqli->query("SELECT COUNT(*) as total FROM User");
$total_users = $stmt->fetch_assoc()['total'];

$stmt = $mysqli->query("SELECT COUNT(*) as total FROM Article");
$total_articles = $stmt->fetch_assoc()['total'];

$stmt = $mysqli->query("SELECT SUM(amount) as total FROM Invoice");
$total_revenue = $stmt->fetch_assoc()['total'] ?? 0;
?>

<div class="container" style="margin-top: 3rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 2rem;">Tableau de bord Admin</h1>
    
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 3rem;">
        <div style="background: linear-gradient(135deg, #0ea5e9, #3b82f6); color: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            <div style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem;"><?= $total_users ?></div>
            <div style="font-size: 1.1rem; opacity: 0.9;">Utilisateurs</div>
        </div>
        
        <div style="background: linear-gradient(135deg, #f97316, #ea580c); color: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            <div style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem;"><?= $total_articles ?></div>
            <div style="font-size: 1.1rem; opacity: 0.9;">Articles</div>
        </div>
        
        <div style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
            <div style="font-size: 3rem; font-weight: 800; margin-bottom: 0.5rem;"><?= number_format($total_revenue, 0) ?> €</div>
            <div style="font-size: 1.1rem; opacity: 0.9;">Revenus totaux</div>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <a href="/php_exam/admin/users.php" style="background: var(--surface); padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); border: 1px solid var(--border); text-align: center; transition: all 0.3s;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">👥</div>
            <h3 style="font-size: 1.5rem; color: var(--text-main);">Gérer les Utilisateurs</h3>
        </a>
        
        <a href="/php_exam/admin/articles.php" style="background: var(--surface); padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); border: 1px solid var(--border); text-align: center; transition: all 0.3s;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🛶</div>
            <h3 style="font-size: 1.5rem; color: var(--text-main);">Gérer les Articles</h3>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
