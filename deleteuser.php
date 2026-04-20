<?php
session_start();

if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: connexion.html");
    exit;
}

$pdo = new PDO('mysql:host=localhost;dbname=login', 'root', '');

$id = $_SESSION["utilisateur_id"];

$stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = :id");
$stmt->execute(['id' => $id]);

session_unset();
session_destroy();

header("Location: connexion.html");
exit;
?>