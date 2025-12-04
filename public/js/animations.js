document.addEventListener('DOMContentLoaded', () => {
    
    // On sélectionne tous les éléments importants de la page (cartes, formulaires, titres...)
    const elements = document.querySelectorAll('.card, .glass-container, .input-group, h1, p, .btn');

    elements.forEach((el, index) => {
        // 1. On les cache au départ pour l'effet de surprise
        el.style.opacity = '0';
        
        // 2. On applique l'animation 'fadeInUp' (définie dans le CSS)
        // Le délai (index * 0.1s) crée l'effet de cascade (un par un)
        el.style.animation = `fadeInUp 0.6s ease-out forwards ${index * 0.1}s`;
    });

    // NOTE : L'effet 3D (Tilt) a été supprimé. Les éléments sont maintenant fixes.
}); 