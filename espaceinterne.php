<?php
session_start();

if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style2.css">
</head>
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
<h1>Bienvenue !</h1>

<p>Connecté en tant que : <?= htmlspecialchars($_SESSION["nom"]) ?></p>
<a href="modifuser.php">Modifier ses information</a>
<div></div>
<a href="logout.php">Se déconnecter</a>
<div></div>
<form action="deleteuser.php" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer votre compte ?');">
    <button type="submit">Supprimer mon compte</button>
</form>



   <div id="background"></div>
   <script src="espaceintern.js"></script>
   <script src="main.js"></script>
</body>
</html>