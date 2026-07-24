import axios from "axios";

export default class Like {
    constructor(LikeElements) {
        this.LikeElements = LikeElements;
        if (this.LikeElements) {
            this.init();
        }
    }

    init() {
        this.LikeElements.map(element => {
            element.addEventListener("click", this.OnCLick);
        });
    }

    OnCLick(event) {
        event.preventDefault();
        const url = this.href;

        axios.get(url).then((res) => {
            const nb = res.data.nbLike;
            const span = this.querySelector("span");

            this.dataset.nb = nb;
            span.innerHTML = nb + " J'aime";

            const thumbsUpFilled = this.querySelector("svg.filled");
            const thumbsUpUnfilled = this.querySelector("svg.unfilled");

            thumbsUpFilled.classList.toggle("d-none");
            thumbsUpUnfilled.classList.toggle("d-none");
        });
    }
}
