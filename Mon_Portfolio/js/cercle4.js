let circularProgress4 = document.querySelector(".circular_progress4"),
    progressValue4 = document.querySelector(".progress_value4");

let progressStartValue4 = 0,
    progressEndValue4 = 68,
    speed4 = 50;  // Augmenter la vitesse en diminuant la valeur

let progress4 = setInterval(() => {
    progressStartValue4++;

    progressValue4.textContent = `${progressStartValue4}%`;
    circularProgress4.style.background = `conic-gradient(#0080ff ${progressStartValue4 * 3.6}deg, #ededed 0deg)`;

    if (progressStartValue4 == progressEndValue4) {
        clearInterval(progress4);
    }
}, speed4);
