
gsap.to("#titre", {
  x: 200,
  duration: 2
});

//animation gsap pour le menu de la page d'accueil 
console.clear();
gsap.registerPlugin(Flip);

const container = document.querySelector(".container");
const cards = gsap.utils.toArray("img", container);
const nextBtn = document.getElementById("next");
const prevBtn = document.getElementById("prev");
let isAnimating = false;
//bouton next du caroussel
nextBtn.addEventListener("click", () => {
  if (isAnimating) return;
  isAnimating = true;
  updateCaterpillar(true);
});
//bouton precedent du carroussel
prevBtn.addEventListener("click", () => {
  if (isAnimating) return;
  isAnimating = true;
  updateCaterpillar(false);
});

const updateCaterpillar = (forward) => {
  const cards = gsap.utils.toArray("img", container);
  const first = cards[0];
  const last = cards[cards.length - 1];
  const state = Flip.getState(cards);//point de reference fiche(enregistrement de la potsion des image)
  let newCard = document.createElement("img");
  gsap.set(newCard, { scale: 0, opacity: 0 });

//creer des fiche et cache des fiche a l'infini 
  if (forward) {
    newCard.src = first.src;
    container.append(newCard);
    first.classList.add("hide");
  } else {
    newCard.src = last.src;
    newCard.innerText = last.innerText;
    container.prepend(newCard);
    last.classList.add("hide");
  }

  Flip.from(state, {
    targets: "img",//indiquer a GSAP d'animer les balise img
    fade: true,//permet le fondu automatique 
    absoluteOnLeave: true,//permet le glissement aux nouvelle fiche sans attendre que les ancienne disparaissent
    onEnter: (els) => {
      gsap.to(els, {
        opacity: 1,//donne une taille normal a la nouvelle fiche
        scale: 1,
        transformOrigin: forward ? "bottom right" : "bottom left"
      });
    },
    onLeave: (els) => {
      gsap.to(els, {
        opacity: 0,//reduit la fiche pour donner l'impression de disparaitre
        scale: 0,
        transformOrigin: forward ? "bottom left" : "bottom right",
        onComplete: () => {
          els[0].remove();
          isAnimating = false;
        }
      });
    }
  });
};
function afficheNotif(){
    const notif = document.getElementById("notif");
    notif.classList.add("visible")

    


    setTimeout(function(){//definit la duree de laffichage de notre notif
        notif.classList.remove("visible");

    },3000);
}