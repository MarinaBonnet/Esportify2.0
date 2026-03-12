import { Controller } from "@hotwired/stimulus";

export default class PopupLogoutController extends Controller {
    static targets = ["modal", "cancel", "confirm"];

    connect() {
        // console.log("Popup logout controller ready");
    }

    open(event) {
        event.preventDefault();
        this.modalTarget.classList.add("active");
    }

    close() {
        this.modalTarget.classList.remove("active");
    }
}
