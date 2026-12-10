<?php
require_once "../../src/auth.php";
require_once "../../src/db.php";
requireAdmin();

$pdo = getPDO();
$id = (int)$_GET['id'];


$stmt = $pdo->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    die("Livre introuvable");
}


$authors = $pdo->query("
    SELECT a.author_id, CONCAT(p.first_name,' ',p.last_name) AS name
    FROM author a
    JOIN person p ON a.person_id = p.person_id
")->fetchAll();


$categories = $pdo->query("
    SELECT category_id, name FROM category
")->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE books SET
        title = ?,
        author_id = ?,
        category_id = ?,
        price = ?,
        stock = ?,
        publication_year = ?,
        isbn = ?
    WHERE book_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['title'],
        $_POST['author'],
        $_POST['category'],
        $_POST['price'],
        $_POST['stock'],
        $_POST['year'],
        $_POST['isbn'],
        $id
    ]);

    header("Location: /webdev/web-dev-book/public/admin/admin.php");
exit;

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier livre</title>
<link rel="stylesheet" href="../assets/edit.css">
</head>
<body>

<h2>✏ Modifier le livre</h2>

<form method="post" class="form-box">

<label>Titre</label>
<input name="title" value="<?= htmlspecialchars($book['title']) ?>" required>

<label>Auteur</label>
<select name="author">
<?php foreach($authors as $a): ?>
<option value="<?= $a['author_id'] ?>"
<?= $a['author_id'] == $book['author_id'] ? 'selected' : '' ?>>
<?= htmlspecialchars($a['name']) ?>
</option>
<?php endforeach; ?>
</select>

<label>Catégorie</label>
<select name="category">
<?php foreach($categories as $c): ?>
<option value="<?= $c['category_id'] ?>"
<?= $c['category_id'] == $book['category_id'] ? 'selected' : '' ?>>
<?= htmlspecialchars($c['name']) ?>
</option>
<?php endforeach; ?>
</select>

<label>Prix</label>
<input type="number" step="0.01" name="price" value="<?= $book['price'] ?>">

<label>Stock</label>
<input type="number" name="stock" value="<?= $book['stock'] ?>">

<label>Année</label>
<input type="number" name="year" value="<?= $book['publication_year'] ?>">

<label>ISBN</label>
<input name="isbn" value="<?= $book['isbn'] ?>">

<button class="btn">💾 Enregistrer</button>
<a href="index.php" class="btn-cancel">↩ Annuler</a>

</form>

</body>
</html>
