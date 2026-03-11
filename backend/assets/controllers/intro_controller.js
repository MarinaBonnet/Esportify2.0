import { Controller } from "@hotwired/stimulus";

/*
 * Controller Stimulus pour gérer l'intro animée Esportify.
 * Ce fichier remplace l'ancien JS "cafouillage" en apportant :
 * - une structure orientée objet
 * - un constructeur naturel via connect()
 * - des targets propres au lieu de querySelector
 * - un code modulaire, lisible et maintenable
 */
export default class IntroController extends Controller {
    // Déclaration des éléments HTML utilisés par le controller
    static targets = ["logo", "explosion", "flash", "sound", "site"];

    /*
     * Méthode appelée automatiquement quand le controller est initialisé.
     * C'est l'équivalent d'un "constructeur" dans une classe JS classique.
     */
    connect() {
        console.log(
            "IntroController connecté - prêt à faire exploser les écrans !",
        );
        const canvas = this.explosionTarget;

        // Contexte 2D pour dessiner les éclairs
        this.ctx = canvas.getContext("2d");

        // Canvas plein écran
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        // On écoute le clic sur le logo pour lancer l'intro
        this.logoTarget.addEventListener("click", () => this.startIntro());
    }

    /*
     * Lance l'animation d'intro :
     * - fade-out du logo
     * - flash lumineux
     * - tempête d'éclairs
     * - lecture du son
     */
    startIntro() {
        // Disparition progressive du logo
        this.logoTarget.style.opacity = "0";

        setTimeout(() => {
            // Affichage du canvas et du flash
            this.explosionTarget.classList.remove("hidden");
            this.flashTarget.classList.remove("hidden");

            // Flash blanc rapide
            this.flashTarget.style.opacity = "1";
            setTimeout(() => {
                this.flashTarget.style.opacity = "0";
            }, 100);

            // Lancement de la tempête d'éclairs
            this.startLightning();

            // Lecture du son (catch pour éviter les erreurs navigateur)
            this.soundTarget.play().catch(() => {});
        }, 500);
    }

    /*
     * Animation principale : génère des éclairs pendant ~420 frames.
     * Ensuite, fait disparaître l'intro et affiche le site.
     */
    startLightning() {
        let frames = 0;
        const canvas = this.explosionTarget;
        const ctx = this.ctx;
        const w = canvas.width;
        const h = canvas.height;

        const animate = () => {
            // Nettoyage du canvas
            ctx.clearRect(0, 0, w, h);

            // Génération de plusieurs éclairs par frame
            for (let i = 0; i < 5; i++) {
                const startX = Math.random() * w;
                const startY = Math.random() * h;
                this.drawLightning(startX, startY);
            }

            frames++;

            // Continue l'animation tant qu'on n'a pas atteint la durée
            if (frames < 420) {
                requestAnimationFrame(animate);
            } else {
                // Fade-out de l'intro
                this.element.classList.add("fade-out");

                // Suppression de l'intro + affichage du site
                setTimeout(() => {
                    this.element.remove();
                    canvas.remove();
                    this.siteTarget.classList.add("visible");
                }, 1500);
            }
        };

        animate();
    }

    /*
     * Dessine un éclair aléatoire :
     * - couleur bleu/violet dynamique
     * - segments irréguliers
     * - épaisseur variable
     */
    drawLightning(x, y) {
        const ctx = this.ctx;

        // Teinte aléatoire dans les tons bleus/violets
        const hue = Math.floor(Math.random() * 60 + 240);
        ctx.strokeStyle = `hsla(${hue}, 100%, 70%, 0.8)`;

        // Épaisseur aléatoire
        ctx.lineWidth = Math.random() * 4 + 2;

        ctx.beginPath();
        ctx.moveTo(x, y);

        // Nombre de segments de l'éclair
        const segments = Math.floor(Math.random() * 12 + 8);

        for (let i = 0; i < segments; i++) {
            x += (Math.random() - 0.5) * 60;
            y += (Math.random() - 0.5) * 60;
            ctx.lineTo(x, y);
        }

        ctx.stroke();
    }
}
