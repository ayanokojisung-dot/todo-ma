const API = "api/taches.php";
const liste = document.getElementById("liste");
const champ = document.getElementById("titre");
const message = document.getElementById("message");
const total = document.getElementById("total");

async function charger() {
  try {
    const reponse = await fetch(API);
    const taches = await reponse.json();
    liste.innerHTML = "";
    taches.forEach((t) => {
      const li = document.createElement("li");
      const span = document.createElement("span");
      span.textContent = t.titre; // textContent : pas d'injection HTML
      const bouton = document.createElement("button");
      bouton.textContent = "Supprimer";
      bouton.addEventListener("click", () => supprimer(t.id));
      li.append(span, bouton);
      liste.appendChild(li);
    });
    total.textContent = taches.length;
  } catch (e) {
    message.textContent = "Impossible de charger les tâches.";
  }
}

async function ajouter() {
  message.textContent = "";
  const reponse = await fetch(API, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ titre: champ.value }),
  });
  if (!reponse.ok) {
    const erreur = await reponse.json();
    message.textContent = erreur.erreur || "Erreur";
    return;
  }
  champ.value = "";
  charger();
}

async function supprimer(id) {
  await fetch(API + "?id=" + id, { method: "DELETE" });
  charger();
}

document.getElementById("btn-ajouter").addEventListener("click", ajouter);
champ.addEventListener("keydown", (e) => { if (e.key === "Enter") ajouter(); });
charger();
