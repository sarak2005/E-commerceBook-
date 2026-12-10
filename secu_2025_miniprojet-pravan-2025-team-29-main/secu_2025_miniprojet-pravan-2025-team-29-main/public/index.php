<?php
require_once "../src/auth.php";
require_once "../src/db.php";



requireLogin(); 



$pdo = getPDO();



$categories = $pdo->query("SELECT category_id, name FROM category WHERE parent_id IS NULL")->fetchAll();


$where = [];
$params = [];

if (!empty($_GET['search'])) {
    $where[] = "b.title LIKE ?";
    $params[] = "%" . $_GET['search'] . "%";
}

if (!empty($_GET['category'])) {
    $where[] = "b.category_id = ?";
    $params[] = $_GET['category'];
}

$sql = "
SELECT 
    b.book_id, b.title, b.price, b.stock, b.image,
    CONCAT(p.first_name,' ',p.last_name) AS author,
    c.name AS category
FROM books b
JOIN author a ON b.author_id = a.author_id
JOIN person p ON a.person_id = p.person_id
JOIN category c ON b.category_id = c.category_id
";

if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ma Librairie</title>
<link rel="stylesheet" href="assets/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>


<header class="top-bar">
    
    <div class="logo">
        <i class="fas fa-book"></i>
        <span>Ma Librairie</span>
    </div>

    
    <form class="search-bar" method="GET">
        <input type="text" name="search" placeholder="Rechercher un livre..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit"><i class="fas fa-search"></i></button>
    </form>

    
    <div class="user-actions">
        <a href="orders.php" class="action-btn" title="Mes commandes">
            <i class="fas fa-clipboard-list"></i>
        </a>
        <a href="cart.php" class="action-btn" title="Panier">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count">0</span>
        </a>
    </div>
</header>


<div class="categories-container">
    <form class="radio-inputs" method="GET">
        <label class="radio">
            <input type="radio" name="category" value="" <?= empty($_GET['category']) ? 'checked' : '' ?> onchange="this.form.submit()">
            <span class="name">Tous les livres</span>
        </label>
        <?php foreach($categories as $c): ?>
        <label class="radio">
            <input type="radio" name="category" value="<?= $c['category_id'] ?>" <?= (!empty($_GET['category']) && $_GET['category'] == $c['category_id']) ? 'checked' : '' ?> onchange="this.form.submit()">
            <span class="name"><?= htmlspecialchars($c['name']) ?></span>
        </label>
        <?php endforeach; ?>
        
        
        <label class="radio">
            <input type="radio" name="category" value="promo" onchange="this.form.submit()">
            <span class="name">Promotions</span>
        </label>
        <label class="radio">
            <input type="radio" name="category" value="nouveautes" onchange="this.form.submit()">
            <span class="name">Nouveautés</span>
        </label>
        <label class="radio">
            <input type="radio" name="category" value="meilleures-ventes" onchange="this.form.submit()">
            <span class="name">Meilleures ventes</span>
        </label>
    </form>
</div>


<main class="books-container">
    <?php if(empty($books)): ?>
        <div class="no-books">
            <i class="fas fa-search fa-3x"></i>
            <h3>Aucun livre trouvé</h3>
            <p>Essayez d'autres termes de recherche</p>
            <a href="?" class="btn-all-books">Voir tous les livres</a>
        </div>
    <?php else: ?>
        <div class="books-grid">
            <?php foreach($books as $b): ?>
           <a href="cards.php?book_id=<?= $b['book_id'] ?>" class="book-card-link">

                <div class="book-card">
                    
                    <div class="book-image">
                        <img src="img/<?= htmlspecialchars($b['image']) ?>" alt="<?= htmlspecialchars($b['title']) ?>">
                        <div class="image-overlay">
                            <span><i class="fas fa-eye"></i> Voir détails</span>
                        </div>
                    </div>
                    
                    
                    <div class="book-info">
                        
                        <div class="category-badge"><?= htmlspecialchars($b['category']) ?></div>
                        
                        
                        <h3 class="book-title"><?= htmlspecialchars($b['title']) ?></h3>
                        
                        
                        <div class="book-meta">
                            <i class="fas fa-user-pen"></i>
                            <span class="book-author"><?= htmlspecialchars($b['author']) ?></span>
                        </div>
                        
                        
                        <div class="book-price"><?= number_format($b['price'], 2) ?> DA</div>
                        
                        
                        <div class="book-footer">
                            <?php if($b['stock'] > 0): ?>
                                <span class="stock-available">
                                    <i class="fas fa-check-circle"></i>
                                    Disponible
                                </span>
                            <?php else: ?>
                                <span class="stock-unavailable">
                                    <i class="fas fa-times-circle"></i>
                                    Non disponible
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

</body>
</html>