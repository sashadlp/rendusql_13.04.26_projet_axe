//code java pour passez du mode sombre a clair
let Bouton = document.getElementById("BoutonTheme");//creatio de la variable qui va permettre de recuperer dans le html l'id boutontheme
let bodyElement = document.getElementById("body"); //creation de la variable qui va permettre de recuperer dans le html l'id body

Bouton.addEventListener("click", function() {
    bodyElement.classList.toggle("light"); //nous permet de passez de sombre a clair en ajoutant ou en enlevant le mode claire
    
    if (bodyElement.classList.contains("light")) {
        Bouton.innerHTML = "Passer en mode sombre";//nous permet de changer de couleur de texte quand on passe en mode sombre
    } else {
        Bouton.innerHTML = "Passer en mode clair"; //nous permet de changer la couleur du texte pour le mettre en mode claire
    }
});

// code java du menu burger
let boutonmenu = document.getElementById("boutonmenu");
let Menu = document.getElementById("Menu");

boutonmenu.addEventListener("click", function() {
    Menu.classList.toggle("show");//permet dafficher ou faire disparaitre le menu 
});

//code java du formulaire
let form = document.querySelector('form')

form.addEventListener('submit', function(event) {
console.log('Envoi du form detecté !')
})

form.addEventListener('submit', function(event) {
event.preventDefault();

let errorContainer = document.querySelector('.message-error')
let errorList = document.querySelector('.message-error ul')

errorList.innerHTML = ""
errorContainer.classList.remove('visible')

let email = document.querySelector('#email')

if(email.value == '') {
console.log("invalide")
} else {
email.classList.add('success')
}

let pseudo = document.querySelector('#pseudo')

if(pseudo.value.length < 6) {

// Je rend visible la zone d'erreur et enleve le succes du pseudo s'il a existé
errorContainer.classList.add('visible')
pseudo.classList.remove('success')

// Creation du message d'erreur
let err = document.createElement('li')
err.innerText = "Le champ pseudo doit contenir au moins 6 caractères"

// Ajout au container
errorList.appendChild(err)

} else {
pseudo.classList.add('success')
}

let password = document.querySelector('#password')
let passwordRepeat = document.querySelector('#password2')


let passCheck = new RegExp(
"^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[-+_!@$%^&*.,?]).+$"
);

// Si le mdp n'a pas 10 caractère ou ne respecte pas la regex
if(password.value.length < 10 || passCheck.test(password.value) == false) {

errorContainer.classList.add('visible')
password.classList.remove('success')

// Creation du message d'erreur
let err = document.createElement('li')
err.innerText = "Le mot de passe doit faire 10 caracteres minimum, contenir minuscule, majuscule, chiffre, caractère"

// Ajout au container
errorList.appendChild(err)

} else {
password.classList.add('success')
}


// verification du mot de passe répété
if(passwordRepeat.value != password.value) {

errorContainer.classList.add('visible')
passwordRepeat.classList.remove('success')

let err = document.createElement('li')
err.innerText = "Les mots de passe ne correspondent pas"

errorList.appendChild(err)

} else {
passwordRepeat.classList.add('success')
}

let successContainer = document.querySelector('.message-success')
successContainer.classList.remove('visible')
//verifier que toute les pre requis sont respecter 
if(
pseudo.classList.contains('success') &&
email.classList.contains('success') &&
password.classList.contains('success') &&
passwordRepeat.classList.contains('success')
){

successContainer.classList.add('visible')

}

})