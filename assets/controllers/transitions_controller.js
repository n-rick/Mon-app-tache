// assets/controllers/transitions_controller.js
import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    connect() {
        if (!document.startViewTransition) return;

        this.handler = event => {
            if (event.defaultPrevented) return;

            event.preventDefault();
            document.startViewTransition(async () => {
                await event.detail.resume();
            });
        };

        document.addEventListener("turbo:before-render", this.handler);
    }

    disconnect() {
        if (this.handler) {
            document.removeEventListener("turbo:before-render", this.handler);
        }
    }
}
