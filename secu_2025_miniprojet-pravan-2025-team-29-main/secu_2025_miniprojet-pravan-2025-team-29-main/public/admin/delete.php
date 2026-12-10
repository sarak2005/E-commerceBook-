<?php
require_once "../../src/auth.php";
require_once "../../src/db.php";
requireAdmin();

$pdo = getPDO();
$id = (int)$_GET['id'];


$stmt = $pdo->prepare("DELETE FROM books WHERE book_id = ?");
$stmt->execute([$id]);

header("Location: /webdev/web-dev-book/public/admin/admin.php");
exit;


