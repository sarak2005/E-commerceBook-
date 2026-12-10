<?php
require_once "../../src/auth.php";
require_once "../../src/db.php";
requireAdmin();

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=book_store;charset=utf8mb4",
        "root",    
        "",        
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    die("Erreur connexion DB : " . $e->getMessage());
}


if (!isset($_SESSION['user_id'])) {
    die("Accès refusé : vous devez être connecté.");
}


$stmt = $pdo->prepare("SELECT role FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $user['role'] != 'admin') {
    die("Accès refusé : vous n'êtes pas admin.");
}


$books = $pdo->query("SELECT b.*, a.author_id, c.name AS category_name
                      FROM books b
                      JOIN author a ON b.author_id = a.author_id
                      JOIN category c ON b.category_id = c.category_id")
             ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestion des livres</title>
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
    <div class="admin-header">Dashboard Admin - BookStore</div>

    <div class="admin-cards">
        <div class="admin-card" onclick="document.getElementById('book-form').style.display='flex'">
            <h3>Ajouter un livre</h3>
            <p>Créer un nouveau livre dans la base.</p>
        </div>
    </div>

    <div class="book-detail-container" id="book-form">
        <div class="book-info">
            <h1>Ajouter un Livre</h1>
            <form action="add.php" method="post" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Titre du livre" required>
                <input type="number" name="price" placeholder="Prix" step="0.01" required>
                <input type="number" name="stock" placeholder="Stock" required>
                <input type="text" name="isbn" placeholder="ISBN">
                <input type="number" name="publication_year" placeholder="Année de publication">
                <select name="author_id" required>
                    <option value="">Sélectionner l'auteur</option>
                    <?php
                    $authors = $pdo->query("SELECT * FROM author")->fetchAll(PDO::FETCH_ASSOC);
                    foreach($authors as $author) {
                        echo "<option value='{$author['author_id']}'>Auteur {$author['author_id']}</option>";
                    }
                    ?>
                </select>
                <select name="category_id" required>
                    <option value="">Sélectionner la catégorie</option>
                    <?php
                    $categories = $pdo->query("SELECT * FROM category")->fetchAll(PDO::FETCH_ASSOC);
                    foreach($categories as $cat) {
                        echo "<option value='{$cat['category_id']}'>{$cat['name']}</option>";
                    }
                    ?>
                </select>
                <input type="file" name="image" accept="image/*">
                <button type="submit">Ajouter</button>
            </form>
        </div>
    </div>

    <h2 style="text-align:center;">Liste des livres</h2>
    <table>
        <tr>
            
            <th>Titre</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Catégorie</th>
            <th>Auteur ID</th>
            <th>Actions</th>
        </tr>
        <?php foreach($books as $book): ?>
        <tr>
            

            <td><?= htmlspecialchars($book['title']) ?></td>
            <td><?= $book['price'] ?></td>
            <td><?= $book['stock'] ?></td>
            <td><?= htmlspecialchars($book['category_name']) ?></td>
            <td><?= $book['author_id'] ?></td>
            <td>
                <a href="edit.php?id=<?= $book['book_id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $book['book_id'] ?>" class="delete">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>






