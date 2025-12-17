document.addEventListener("DOMContentLoaded", function() {
    const workCards = document.querySelectorAll('.work-card.fade-in');

    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1  
    });

    workCards.forEach(card => {
        observer.observe(card);
    });
});