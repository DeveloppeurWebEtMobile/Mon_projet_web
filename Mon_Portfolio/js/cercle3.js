let circularProgress3 = document.querySelector(".circular_progress3"),
    progressValue3 = document.querySelector(".progress_value3");

let progressStartValue3 = 0,
    progressEndValue3 = 50,
    speed3 = 50;  // Augmenter la vitesse en diminuant la valeur

let progress3 = setInterval(() => {
    progressStartValue3++;

    progressValue3.textContent = `${progressStartValue3}%`;
    circularProgress3.style.background = `conic-gradient(#0080ff ${progressStartValue3 * 3.6}deg, #ededed 0deg)`;

    if (progressStartValue3 == progressEndValue3) {
        clearInterval(progress3);
    }
}, speed3);
