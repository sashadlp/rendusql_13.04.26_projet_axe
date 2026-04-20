
let prenomSauvegarde = localStorage.getItem("prenom");
if (prenomSauvegarde !== null) {//permet d'afficher le prenom personnaliser

document.getElementById("titre").textContent =
"Bienvenue, " + prenomSauvegarde + " !";
}
function sauvegarder() {
let prenom = document.getElementById("inputPrenom").value;
if (prenom.trim() === "") {//verifie que la saisie ne contien pas que des espace
alert("Entrez un prénom !");
return;
}
localStorage.setItem("prenom", prenom);//enregistre le prenom saisi
document.getElementById("titre").textContent = "Bienvenue, " + prenom + " !";
document.getElementById("inputPrenom").value = "";
}