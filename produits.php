<?php
session_start();
// Connexion à la base de données
$conn = new mysqli("localhost", "username", "password", "dbname");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Récupérer les produits
$sql = "SELECT * FROM produits";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Produits</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="produits.php">Produits</a></li>
                <li><a href="inscription.php">Inscription</a></li>
                <li><a href="connexion.php">Connexion</a></li>
                <li><a href="panier.php">Panier</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h1>Produits</h1>
        <div class="produits">
            <?php
            while ($row = $result->fetch_assoc()) {
                echo '<div class="produit">';
                echo '<a href="produit.php?id='"produit.php?id=' . $row[""id""] . '"'">';
                echo '<img src="'"' . $row[""image""] . '"'" alt="'"' . $row[""nom""] . '"'">';
                echo '<h2>' . $row["nom"] . '</h2>';
                echo '<p>' . $row["description"] . '</p>';
                echo '<p>Prix : ' . $row["prix"] . ' €</p>';
                echo '</div>';
            }
            ?>
        </div>
    </main>
</body>
</html>
