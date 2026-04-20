<?php
session_start();

if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: connexion.html");
    exit;
}

$pdo = new PDO('mysql:host=localhost;dbname=login', 'root', '');

$id = $_SESSION["utilisateur_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $nom = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $motdepasse = trim($_POST["motdepasse"]);

    if (!empty($nom) && !empty($email) && !empty($motdepasse)) {

        $motdepasseHash = password_hash($motdepasse, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE utilisateurs 
                               SET nom = :nom, email = :email, motdepasse = :motdepasse
                               WHERE id = :id");

        $stmt->execute([
            'nom' => $nom,
            'email' => $email,
            'motdepasse' => $motdepasseHash,
            'id' => $id
        ]);

        $_SESSION["nom"] = $nom;
        $_SESSION["email"] = $email;

        $message = "Informations mises à jour avec succès !";
    }
}

$stmt = $pdo->prepare("SELECT nom, email FROM utilisateurs WHERE id = :id");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier mes informations</title>
	    <link rel="stylesheet" href="style2.css">

</head>
<body>
<body>
    <div id="Menu">
    <a href="accueil.html">Accueil</a>
    <a href="Boutique.html">Boutique</a>
    <a href="place du marché.html">Place du marché</a>
    <a href="Ma collection.html">Ma collection</a>
    <a href="A propos de nous.html">À propos de nous</a>
    <a href="connexion.html">Espace interne</a>
</div>



<body id="body">
    <div class="section section1"> 
        <img src="Unico_Anello.png" alt="" height="150" width="150">
        <h1><a href="accueil.html">Green Dragon</a></h1>
        
        <button id="boutonmenu">☰</button><!--bouton pour ouvrir notre menu latteral-->
         <button id="BoutonTheme">Passer en mode clair</button> <!--bouton pour passez du mode clair au mode sombre-->
    </div>
<h1>Modifier mes informations</h1>

<?php if (!empty($message)) echo "<p>$message</p>"; ?>

<form method="POST">
    
    <label>Nom :</label>
    <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
    <br><br>

    <label>Email :</label>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
    <br><br>

    <label>Nouveau mot de passe :</label>
    <input type="password" name="motdepasse" required>
    <br><br>

    <button type="submit">Mettre à jour</button>
</form>

<br>
<a href="espaceinterne.php">Retour</a>

</body>
</html>