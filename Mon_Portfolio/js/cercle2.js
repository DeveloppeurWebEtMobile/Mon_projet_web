let circularProgress2 = document.querySelector(".circular_progress2"),
    progressValue2 = document.querySelector(".progress_value2");

let progressStartValue2 = 0,
    progressEndValue2 = 80,
    speed2 = 50;  // Augmenter la vitesse en diminuant la valeur

let progress2 = setInterval(() => {
    progressStartValue2++;

    progressValue2.textContent = `${progressStartValue2}%`;
    circularProgress2.style.background = `conic-gradient(#0080ff ${progressStartValue2 * 3.6}deg, #ededed 0deg)`;

    if (progressStartValue2 == progressEndValue2) {
        clearInterval(progress2);
    }
}, speed2);
