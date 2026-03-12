import { Controller } from "@hotwired/stimulus";

export default class EventModalController extends Controller {
    static targets = [
        "modal",
        "title",
        "description",
        "date",
        "end",
        "organizer",
        "players",
        "status",
    ];

    open(event) {
        const id = event.currentTarget.dataset.id;

        fetch(`/tournament/${id}/json`)
            .then((response) => response.json())
            .then((data) => {
                this.titleTarget.textContent = data.name;
                this.descriptionTarget.textContent = data.description;
                this.dateTarget.textContent = data.start;
                this.endTarget.textContent = data.end;
                this.organizerTarget.textContent = data.organizer;
                this.playersTarget.textContent = data.players;
                this.statusTarget.textContent = data.status;

                this.modalTarget.classList.remove("hidden");
            });
    }

    close() {
        this.modalTarget.classList.add("hidden");
    }
}
