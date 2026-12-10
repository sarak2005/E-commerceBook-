<?php
require_once "../../src/auth.php";
require_once "../../src/db.php";
requireAdmin();

$pdo = getPDO();


$authors = $pdo->query("
    SELECT a.author_id, CONCAT(p.first_name,' ',p.last_name) AS name
    FROM author a
    JOIN person p ON a.person_id = p.person_id
")->fetchAll(PDO::FETCH_ASSOC);


$categories = $pdo->query("SELECT category_id, name FROM category")->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $author_id = $_POST['author_id'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'] ?? 0;
    $year = $_POST['publication_year'] ?? null;
    $isbn = $_POST['isbn'] ?? '';
    
   
    if (!empty($isbn)) {
        $check = $pdo->prepare("SELECT COUNT(*) FROM books WHERE isbn = ?");
        $check->execute([$isbn]);
        if ($check->fetchColumn() > 0) {
            die("❌ ISBN déjà existant. Veuillez entrer un autre ISBN.");
        }
    }

    $image = 'uploads/default.jpg'; 
    $uploadDir = __DIR__ . '/../uploads/'; 

    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $destination = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            
            $image = 'uploads/' . $filename;
        } else {
            die("❌ Erreur lors de l'upload de l'image.");
        }
    }

   
    $stmt = $pdo->prepare("
        INSERT INTO books (title, author_id, category_id, price, stock, publication_year, isbn, image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$title, $author_id, $category_id, $price, $stock, $year, $isbn, $image]);

    
    header("Location: /webdev/web-dev-book/public/admin/admin.php");
exit;

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter un livre</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h2>➕ Ajouter un livre</h2>

<form method="post" enctype="multipart/form-data">
    <label>Titre</label>
    <input name="title" required>

    <label>Auteur</label>
    <select name="author_id" required>
        <option value="">Sélectionner</option>
        <?php foreach($authors as $a): ?>
            <option value="<?= $a['author_id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <label>Catégorie</label>
    <select name="category_id" required>
        <option value="">Sélectionner</option>
        <?php foreach($categories as $c): ?>
            <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <label>Prix (DA)</label>
    <input type="number" step="0.01" name="price" required>

    <label>Stock</label>
    <input type="number" name="stock" value="0">

    <label>Année de publication</label>
    <input type="number" name="publication_year">

    <label>ISBN</label>
    <input name="isbn">

    <label>Image</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit">Ajouter</button>
</form>

</body>
</html>

