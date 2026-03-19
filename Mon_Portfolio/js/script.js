function showContent(section) {
    const contents = document.querySelectorAll('.content');
    contents.forEach(content => {
        content.classList.remove('active');
    });
    
    const activeContent = document.getElementById(section);
    if (activeContent) {
        activeContent.classList.add('active');
    }
}

// Afficher le contenu de la section "home" par défaut
document.addEventListener('DOMContentLoaded', (event) => {
    showContent('home');
});
