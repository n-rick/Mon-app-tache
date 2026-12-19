import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    open() {
        const dialog = document.getElementById("more-dialog");
        if (dialog && typeof dialog.showModal === "function") {
            dialog.showModal();
        }
    }

    close() {
        const dialog = document.getElementById("more-dialog");
        if (dialog && dialog.open) {
            dialog.close();
        }
    }
}
