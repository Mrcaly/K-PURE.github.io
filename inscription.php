<?php
session_start();
// Connexion à la base de données
$conn = new mysqli("localhost", "username", "password", "dbname");

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Traitement du formulaire d'inscription
if (isset($_POST["inscription"])) {
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $motDePasse = $_POST["motDePasse"];

    // Insérer les données dans la base de données
    $sql = "INSERT INTO utilisateurs (nom, email, motDePasse) VALUES ('$nom', '$email', '$motDePasse')";
    if ($conn->query($sql) === TRUE) {
        echo "Inscription réussie !";
    } else {
        echo "Erreur lors de l'inscription : " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inscription</title>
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
        <h1>Inscription</h1>
        <form method="post">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom"><br><br>
            <label for="email">Email</label>
            <input type="email" id="email" name="email"><br><br>
            <label for="motDePasse">Mot de passe</label>
            <input type="password" id="motDePasse" name="motDePasse"><br><br>
            <input type="submit" name="inscription" value="Inscription">
        </form>
    </main>
</body>
</html>
