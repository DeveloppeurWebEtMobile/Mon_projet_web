let circularProgress = document.querySelector(".circular_progress"),
    progressValue = document.querySelector(".progress_value");

let progressStartValue = 0,
    progressEndValue = 96,
    speed = 50;  // Augmenter la vitesse en diminuant la valeur

let progress = setInterval(() => {
    progressStartValue++;

    progressValue.textContent = `${progressStartValue}%`;
    circularProgress.style.background = `conic-gradient(#0080ff ${progressStartValue * 3.6}deg, #ededed 0deg)`;

    if (progressStartValue == progressEndValue) {
        clearInterval(progress);
    }
}, speed);

