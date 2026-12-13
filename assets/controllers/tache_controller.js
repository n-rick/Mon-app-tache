import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static values = {
        url: String
    };

    demarrer(event) {
        this._appelerApi(event, "Patientez...");
    }

    terminer(event) {
        this._appelerApi(event, "Envoi...");
    }

    async _appelerApi(event, texteChargement) {
        event.preventDefault();

        const bouton = event.currentTarget;
        const carte = bouton.closest(".tache-card");
        const statutSpan = carte.querySelector(".tache-statut");

        bouton.disabled = true;
        bouton.textContent = texteChargement;

        try {
            const reponse = await fetch(this.urlValue, {
                method: "PATCH",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                }
            });

            if (!reponse.ok) {
                throw new Error("Erreur lors de la requête");
            }

            const data = await reponse.json();

            // Mise à jour de l'interface
            statutSpan.textContent = "Statut : " + data.statutLibelle;
            bouton.remove();

            // Optionnel : Si on veut recharger la page pour faire apparaître le prochain bouton
            // window.location.reload();
        } catch (erreur) {
            console.error(erreur);
            alert("Une erreur est survenue.");
            bouton.disabled = false;
            bouton.textContent = "Erreur";
        }
    }
}
