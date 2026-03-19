document.addEventListener('DOMContentLoaded', function() {
    var scrollToTopBtn = document.getElementById('scrollToTop');

    window.addEventListener('scroll', function() {
        // Affiche la flèche lorsque l'utilisateur défiler plus de 20px
        if (window.pageYOffset > 20) {
            scrollToTopBtn.classList.add('show');
        } else {
            scrollToTopBtn.classList.remove('show');
        }
    });

    // Fait défiler vers le haut lorsqu'on clique sur la flèche
    scrollToTopBtn.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
