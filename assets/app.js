import Like from "./scripts/like.js";
import "./stimulus_bootstrap.js";
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import "./styles/app.css";

console.log("This log comes from assets/app.js - welcome to AssetMapper! 🎉");

document.addEventListener("DOMContentLoaded", () => {
    const likeElements = [].slice.call(document.querySelectorAll("a[data-action='like']"));
    if (likeElements) {
        new Like(likeElements);
    }
});
