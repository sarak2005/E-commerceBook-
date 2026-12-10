<?php
require 'bd.php';


$sql = "SELECT * FROM person ";
$stmt = $pdo->query($sql);


$books = $stmt->fetchAll();

echo "<h2>Contenu de la table book</h2>";

if (count($books) === 0) {
    echo "La table book est vide.";
} else {
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>";

    
    foreach (array_keys($books[0]) as $column) {
        echo "<th>$column</th>";
    }

    echo "</tr>";

    
    foreach ($books as $book) {
        echo "<tr>";
        foreach ($book as $value) {
            echo "<td>$value</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
}



