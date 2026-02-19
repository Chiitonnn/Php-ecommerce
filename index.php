<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$search = trim($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'date_desc';

$allowed_sorts = [
    'date_desc'  => 'publication_date DESC',
    'date_asc'   => 'publication_date ASC',
    'price_asc'  => 'Article.price ASC',
    'price_desc' => 'Article.price DESC',
];
$order_by = $allowed_sorts[$sort] ?? 'publication_date DESC';
?>

<div class="hero">
    <div class="container">
        <h1>Kayaks Premium</h1>
        <p>Découvrez notre sélection de kayaks de haute qualité pour tous vos besoins d'aventure aquatique.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="/php_exam/register.php" class="btn btn-primary">Commencer</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <h2 style="font-family: var(--font-heading); font-size: 1.75rem; font-weight: 700;">Nos Kayaks</h2>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/php_exam/sell.php" class="btn btn-primary">Vendre un kayak</a>
        <?php endif; ?>
    </div>

    <form method="GET" style="display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Rechercher un kayak..."
            value="<?= htmlspecialchars($search) ?>"
            style="flex: 1; min-width: 200px;"
        >
        <select name="sort" class="form-control" style="width: auto;" onchange="this.form.submit()">
            <option value="date_desc"  <?= $sort === 'date_desc'  ? 'selected' : '' ?>>Plus récents</option>
            <option value="date_asc"   <?= $sort === 'date_asc'   ? 'selected' : '' ?>>Plus anciens</option>
            <option value="price_asc"  <?= $sort === 'price_asc'  ? 'selected' : '' ?>>Prix croissant</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Prix décroissant</option>
        </select>
        <button type="submit" class="btn btn-outline">Rechercher</button>
        <?php if ($search): ?>
            <a href="/php_exam/index.php" class="btn btn-outline">✕ Effacer</a>
        <?php endif; ?>
    </form>

    <?php
    if (!empty($search)) {
        $search_param = '%' . $search . '%';
        $sql = "SELECT Article.*, User.username as author FROM Article 
                JOIN User ON Article.author_id = User.id 
                WHERE Article.name LIKE ? OR Article.description LIKE ?
                ORDER BY $order_by";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ss", $search_param, $search_param);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $sql = "SELECT Article.*, User.username as author FROM Article 
                JOIN User ON Article.author_id = User.id 
                ORDER BY $order_by";
        $result = $mysqli->query($sql);
    }
    ?>

    <?php if ($search): ?>
        <p style="color: var(--text-muted); margin-bottom: 1rem;">
            <?= $result->num_rows ?> résultat(s) pour "<strong><?= htmlspecialchars($search) ?></strong>"
        </p>
    <?php endif; ?>

    <div class="grid">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="card">
                    <?php if($row['image_url']): ?>
                        <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="card-img-top">
                    <?php else: ?>
                        <div style="width: 100%; height: 280px; background-color: var(--gray-100); display: flex; align-items: center; justify-content: center; color: var(--gray-500); font-size: 3rem;">🛶</div>
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h3 class="card-title"><?= htmlspecialchars($row['name']) ?></h3>
                        <p class="text-muted" style="font-size: 0.95rem; margin-bottom: 1rem;">
                            <?= substr(htmlspecialchars($row['description']), 0, 100) ?>...
                        </p>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                            <span class="card-price"><?= number_format($row['price'], 2) ?> €</span>
                            <a href="/php_exam/detail.php?id=<?= $row['id'] ?>" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Voir détails</a>
                        </div>
                        <div style="margin-top: 1rem; font-size: 0.85rem; color: var(--gray-500);">
                            Par <?= htmlspecialchars($row['author']) ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 4rem 2rem; background-color: var(--gray-100); border-radius: var(--radius);">
                <div style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;">🛶</div>
                <h3 style="margin-bottom: 1rem; font-size: 1.5rem; font-weight: 600;">
                    <?= $search ? 'Aucun résultat trouvé' : 'Aucun kayak disponible' ?>
                </h3>
                <p class="text-muted" style="margin-bottom: 2rem;">
                    <?= $search ? 'Essayez avec d\'autres mots-clés.' : 'Soyez le premier à mettre en vente un kayak.' ?>
                </p>
                <?php if (!$search && isset($_SESSION['user_id'])): ?>
                    <a href="/php_exam/sell.php" class="btn btn-primary">Vendre un kayak</a>
                <?php elseif (!$search): ?>
                    <a href="/php_exam/register.php" class="btn btn-primary">S'inscrire</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
