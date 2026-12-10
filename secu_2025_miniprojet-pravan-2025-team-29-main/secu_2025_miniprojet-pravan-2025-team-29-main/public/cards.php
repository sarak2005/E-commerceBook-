<?php
require_once "../src/auth.php";
require_once "../src/db.php";



requireLogin();
$userId = currentUserId();


if (!isset($_GET['book_id'])) {
    header("Location: index.php");
    exit();
}

$bookId = (int)$_GET['book_id'];


$sql = "
   SELECT 
    b.book_id,
    b.title,
    b.price,
    b.stock,
    b.image,              
    b.publication_year,
    b.isbn,
    CONCAT(p.first_name, ' ', p.last_name) AS author_name,
    c.name AS category_name
FROM books b
JOIN author a ON b.author_id = a.author_id
JOIN person p ON a.person_id = p.person_id
JOIN category c ON b.category_id = c.category_id
WHERE b.book_id = :bid
LIMIT 1
";
$stmt = $pdo->prepare($sql);
$stmt->execute([':bid' => $bookId]);
$book = $stmt->fetch();

if (!$book) {
    echo "Livre non trouvé.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book['title']) ?></title>
    <link rel="stylesheet" href="assets/cards.css">
</head>
<body>
<div class="book-detail-container">
    <div class="book-image">
        <img src="img/<?= htmlspecialchars($book['image']) ?>"
             alt="<?= htmlspecialchars($book['title']) ?>">
    </div>
    <div class="book-info">
        <h1><?= htmlspecialchars($book['title']) ?></h1>
        <p><strong>Auteur :</strong> <?= htmlspecialchars($book['author_name']) ?></p>
        <p><strong>Catégorie :</strong> <?= htmlspecialchars($book['category_name']) ?></p>
        <p><strong>Année :</strong> <?= $book['publication_year'] ?></p>
        <p><strong>ISBN :</strong> <?= htmlspecialchars($book['isbn']) ?></p>
        <p><strong>Prix :</strong> <?= number_format($book['price'], 2, ',', ' ') ?> DA</p>
        <p><strong>Stock :</strong> 
            <span style="color:<?= $book['stock']>0 ? 'green' : 'red' ?>;">
                <?= $book['stock'] > 0 ? 'Disponible' : 'Rupture de stock' ?>
            </span>
        </p>

    
        <form method="POST" action="cart.php">
            <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
            <input type="hidden" name="quantity" value="1">
            <input type="hidden" name="action" value="add">
            <button class="button">
                <span class="label">+ Ajouter au panier</span>
            </button>
        </form>

        
        <a href="index.php" class="back-button">← Retour au catalogue</a>
    </div>
</div>
</body>
</html>

