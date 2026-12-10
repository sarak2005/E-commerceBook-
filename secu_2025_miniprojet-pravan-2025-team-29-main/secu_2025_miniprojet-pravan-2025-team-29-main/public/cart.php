<?php

require_once "../src/auth.php";
require_once "../src/db.php";


requireLogin();
$userId = currentUserId();


$error   = "";
$success = "";


$sqlFindOrder = "SELECT order_id FROM orders WHERE user_id = :uid AND status = 'Pending' LIMIT 1";
$stmtFind = $pdo->prepare($sqlFindOrder);
$stmtFind->execute([':uid' => $userId]);
$currentOrder = $stmtFind->fetch();

if ($currentOrder) {
    $orderId = $currentOrder['order_id'];
} else {
    $sqlNewOrder = "INSERT INTO orders (user_id, status, total) VALUES (:uid, 'Pending', 0.00)";
    $stmtNew = $pdo->prepare($sqlNewOrder);
    $stmtNew->execute([':uid' => $userId]);
    $orderId = $pdo->lastInsertId();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

    
        if ($action === 'add' && isset($_POST['book_id'], $_POST['quantity'])) {
            $bookId   = (int)$_POST['book_id'];
            $quantity = (int)$_POST['quantity'];

            
            $stmtPrice = $pdo->prepare("SELECT price FROM books WHERE book_id = :bid");
            $stmtPrice->execute([':bid' => $bookId]);
            $bookData = $stmtPrice->fetch();

            if (!$bookData) {
                $error = "Livre introuvable.";
            } else {
                $unitPrice = $bookData['price'];

                
                $stmtCheck = $pdo->prepare("
                    SELECT order_detail_id, quantity 
                    FROM order_details 
                    WHERE order_id = :oid AND book_id = :bid
                ");
                $stmtCheck->execute([
                    ':oid' => $orderId,
                    ':bid' => $bookId
                ]);
                $existing = $stmtCheck->fetch();

                if ($existing) {
                    
                    $stmtUp = $pdo->prepare("
                        UPDATE order_details 
                        SET quantity = quantity + :qty 
                        WHERE order_detail_id = :odid
                    ");
                    $stmtUp->execute([
                        ':qty'  => $quantity,
                        ':odid' => $existing['order_detail_id']
                    ]);
                } else {
                    
                    $stmtIns = $pdo->prepare("
                        INSERT INTO order_details (order_id, book_id, quantity, unit_price)
                        VALUES (:oid, :bid, :qty, :price)
                    ");
                    $stmtIns->execute([
                        ':oid'   => $orderId,
                        ':bid'   => $bookId,
                        ':qty'   => $quantity,
                        ':price' => $unitPrice
                    ]);
                }

                $success = "Livre ajouté au panier.";
            }
        }

        
        if ($action === 'update' && isset($_POST['order_detail_id'], $_POST['quantity'])) {
            $odId     = (int)$_POST['order_detail_id'];
            $quantity = (int)$_POST['quantity'];
            if ($quantity <= 0) {
                $sqlDel = "DELETE FROM order_details WHERE order_detail_id = :odid AND order_id = :oid";
                $stmtDel = $pdo->prepare($sqlDel);
                $stmtDel->execute([':odid'=>$odId, ':oid'=>$orderId]);
                $success = "Article retiré du panier.";
            } else {
                $sqlUp = "UPDATE order_details SET quantity = :qty WHERE order_detail_id = :odid AND order_id = :oid";
                $stmtUp = $pdo->prepare($sqlUp);
                $stmtUp->execute([':qty'=>$quantity, ':odid'=>$odId, ':oid'=>$orderId]);
                $success = "Quantité mise à jour.";
            }
        }

        
        if ($action === 'remove' && isset($_POST['order_detail_id'])) {
            $odId = (int)$_POST['order_detail_id'];
            $sqlDel = "DELETE FROM order_details WHERE order_detail_id = :odid AND order_id = :oid";
            $stmtDel = $pdo->prepare($sqlDel);
            $stmtDel->execute([':odid'=>$odId, ':oid'=>$orderId]);
            $success = "Article retiré du panier.";
        }

        
        if ($action === 'clear') {
            $sqlClear = "DELETE FROM order_details WHERE order_id = :oid";
            $stmtClear = $pdo->prepare($sqlClear);
            $stmtClear->execute([':oid'=>$orderId]);
            $success = "Panier vidé.";
        }
    }
}


$sqlCart = "
    SELECT od.order_detail_id, od.book_id, od.quantity, od.unit_price, b.title
    FROM order_details od
    JOIN books b ON od.book_id = b.book_id
    WHERE od.order_id = :oid
";
$stmtCart = $pdo->prepare($sqlCart);
$stmtCart->execute([':oid' => $orderId]);
$cartRows = $stmtCart->fetchAll();


$total = 0.0;
foreach ($cartRows as $row) {
    $total += $row['unit_price'] * $row['quantity'];
}


$sqlUpdateTotal = "UPDATE orders SET total = :total WHERE order_id = :oid";
$stmtUpdateTotal = $pdo->prepare($sqlUpdateTotal);
$stmtUpdateTotal->execute([':total'=>$total, ':oid'=>$orderId]);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mon panier</title>
<link rel="stylesheet" href="assets/cart.css">
<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header class="top-bar">
   

    <nav class="user-actions">
        <a href="index.php" class="action-btn" title="Catalogue">
            <i class="fas fa-home"></i>
        </a>

        <a href="cart.php" class="action-btn" title="Panier">
            <i class="fas fa-shopping-cart"></i>
        </a>

        <a href="logout.php" class="action-btn" title="Déconnexion">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </nav>
</header>


<div class="container">
    <h1>Mon panier</h1>

    <?php if ($error !== ""): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <?php if ($success !== ""): ?>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <?php if (count($cartRows) === 0): ?>
        <p>Votre panier est vide.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Livre</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($cartRows as $row): ?>
                <?php $subTotal = $row['unit_price'] * $row['quantity']; ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo number_format($row['unit_price'],2,',',' '); ?> DA</td>
                    <td>
                        <form method="POST" action="cart.php" class="inline-form">
                            <input type="hidden" name="order_detail_id" value="<?php echo (int)$row['order_detail_id']; ?>">
                            <input type="number" name="quantity" value="<?php echo (int)$row['quantity']; ?>" min="0">
                            <input type="hidden" name="action" value="update">
                            <input type="submit" class="update-btn" value="Mettre à jour">
                        </form>
                    </td>
                    <td><?php echo number_format($subTotal,2,',',' '); ?> DA</td>
                    <td>
                        <form method="POST" action="cart.php" class="inline-form">
                            <input type="hidden" name="order_detail_id" value="<?php echo (int)$row['order_detail_id']; ?>">
                            <input type="hidden" name="action" value="remove">
                            <input type="submit" class="remove-btn" value="Retirer">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="total">Total : <?php echo number_format($total,2,',',' '); ?> DA</div>

        <div class="cart-actions">
            <form method="POST" action="cart.php" class="inline-form">
                <input type="hidden" name="action" value="clear">
                <input type="submit" class="clear-btn" value="Vider le panier">
            </form>

            <form method="GET" action="chekout.php" class="inline-form">
                <input type="submit" class="checkout-btn" value="Confirmer la commande">
            </form>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
