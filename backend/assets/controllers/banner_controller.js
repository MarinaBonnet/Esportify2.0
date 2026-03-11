import { Controller } from "@hotwired/stimulus";

export default class BannerController extends Controller {
    connect() {
        const phrases = [
            "Esport Tournois Français",
            "Compétitions en Ligne",
            "Tournois Multijoueurs",
            "Classements et Récompenses",
        ];

        const banner = this.element;
        let index = 0;

        function updateBanner() {
            banner.classList.remove("is-visible");

            setTimeout(() => {
                banner.textContent = phrases[index];
                banner.classList.add("is-visible");
                index = (index + 1) % phrases.length;
            }, 200);
        }

        banner.classList.add("is-visible");
        setInterval(updateBanner, 2000);
    }
}
