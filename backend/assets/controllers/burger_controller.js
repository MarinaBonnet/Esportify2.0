import { Controller } from "@hotwired/stimulus";

export default class BurgerController extends Controller {
    static targets = ["button", "menu"];

    toggle() {
        this.buttonTarget.classList.toggle("active");
        this.menuTarget.classList.toggle("open");
    }
}
