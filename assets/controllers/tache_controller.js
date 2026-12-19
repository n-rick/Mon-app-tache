import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static values = { url: String };

    demarrer(event) {
        this._appelerApi(event, "Patientez...");
    }
    terminer(event) {
        this._appelerApi(event, "Envoi...");
    }
    valider(event) {
        this._appelerApi(event, "Validation...", null, true);
    }

    reprendre(event) {
        this._appelerApi(event, "En cours...");
    }

    abandonner(event) {
        this._appelerApi(event, "Abandon...", null, true); // true = on supprime la carte
    }

    marquerARefaire(event) {
        // On récupère la valeur du select qui se trouve dans la même carte
        const carte = event.currentTarget.closest(".tache-card");
        const select = carte.querySelector("select");
        const penalite = select ? select.value : "AUCUNE";

        this._appelerApi(event, "Envoi...", { penalite: penalite }, true);
    }

    marquerNonFait(event) {
        const carte = event.currentTarget.closest(".tache-card");
        const select = carte.querySelector("select");
        const penalite = select ? select.value : "DEFAUT";

        this._appelerApi(event, "Envoi...", { penalite: penalite }, true);
    }

    async _appelerApi(
        event,
        texteChargement,
        bodyData = null,
        supprimerCarte = false
    ) {
        event.preventDefault();
        const bouton = event.currentTarget;
        const carte = bouton.closest(".tache-card");
        const statutSpan = carte.querySelector(".tache-statut");

        bouton.disabled = true;
        bouton.textContent = texteChargement;

        javascript;
        window.dispatchEvent(new CustomEvent("loader:start"));

        try {
            const options = {
                method: "PATCH",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                }
            };

            if (bodyData) {
                options.headers["Content-Type"] = "application/json";
                options.body = JSON.stringify(bodyData);
            }

            const reponse = await fetch(this.urlValue, options);
            if (!reponse.ok) {
                let msg = "Erreur lors de la requête";
                try {
                    const err = await reponse.json();
                    if (err && err.message) msg = err.message;
                } catch (_) {}
                throw new Error(msg);
            }

            const data = await reponse.json();

            if (!supprimerCarte && statutSpan) {
                statutSpan.textContent = "Statut : " + data.statutLibelle;
            }

            if (supprimerCarte) {
                carte.remove();
                if (document.querySelectorAll(".tache-card").length === 0)
                    window.location.reload();
            } else {
                bouton.remove();
            }
        } catch (erreur) {
            console.error(erreur);
            alert(erreur.message || "Une erreur est survenue.");
            bouton.disabled = false;
            bouton.textContent = "Erreur";
        } finally {
            window.dispatchEvent(new CustomEvent("loader:stop"));
        }
    }
}
