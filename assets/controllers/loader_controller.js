import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    connect() {
        this.loader = document.getElementById("top-loader");
        this.timer = null;

        document.addEventListener("turbo:before-fetch-request", () =>
            this.start()
        );
        document.addEventListener("turbo:load", () => this.done());
        document.addEventListener("turbo:fetch-request-error", () =>
            this.done()
        );

        // Pour les fetch manuels (Stimulus)
        window.addEventListener("loader:start", () => this.start());
        window.addEventListener("loader:stop", () => this.done());
    }

    start() {
        if (!this.loader) return;
        clearTimeout(this.timer);
        this.loader.classList.remove("done", "mid");
        this.loader.classList.add("active");
        this.timer = setTimeout(() => {
            this.loader.classList.add("mid");
        }, 400);
    }

    done() {
        if (!this.loader) return;
        clearTimeout(this.timer);
        this.loader.classList.remove("active", "mid");
        this.loader.classList.add("done");
        this.timer = setTimeout(() => {
            this.loader.classList.remove("done");
            this.loader.style.width = "0";
        }, 500);
    }
}
