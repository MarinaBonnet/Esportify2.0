import { Controller } from "@hotwired/stimulus";

export default class CarouselController extends Controller {
    static targets = ["track", "prev", "next"];

    connect() {
        this.scrollAmount = window.innerWidth < 768 ? 200 : 300;
        this.autoplayDelay = 4000;
        this.autoplayInterval = null;

        this.startAutoplay();
    }

    // --- Défilement ---
    scroll(direction) {
        const track = this.trackTarget;

        if (direction === "next") {
            if (
                track.scrollLeft + track.clientWidth >=
                track.scrollWidth - 10
            ) {
                track.scrollTo({ left: 0, behavior: "smooth" });
            } else {
                track.scrollBy({ left: this.scrollAmount, behavior: "smooth" });
            }
        } else if (track.scrollLeft <= 0) {
            track.scrollTo({ left: track.scrollWidth, behavior: "smooth" });
        } else {
            track.scrollBy({
                left: -this.scrollAmount,
                behavior: "smooth",
            });
        }
    }

    // --- Autoplay ---
    startAutoplay() {
        this.autoplayInterval = setInterval(() => {
            this.scroll("next");
        }, this.autoplayDelay);
    }

    stopAutoplay() {
        clearInterval(this.autoplayInterval);
    }

    restartAutoplay() {
        this.stopAutoplay();
        this.startAutoplay();
    }

    // --- Actions boutons ---
    next() {
        this.scroll("next");
        this.pulse(this.nextTarget);
        this.restartAutoplay();
    }

    prev() {
        this.scroll("prev");
        this.pulse(this.prevTarget);
        this.restartAutoplay();
    }

    // --- Effet néon K‑2000 ---
    pulse(button) {
        button.classList.add("neon-pulse");
        setTimeout(() => button.classList.remove("neon-pulse"), 400);
    }

    // --- Pause au survol ---
    mouseenter() {
        this.stopAutoplay();
    }

    mouseleave() {
        this.startAutoplay();
    }
}
