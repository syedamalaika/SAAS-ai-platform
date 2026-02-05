// public/js/main.js

document.addEventListener('DOMContentLoaded', () => {
    console.log('Anti-Gravity AI Platform Initialized');

    // Smooth Scroll for Navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Simple Animation for the Visualizer
    const visualizer = document.getElementById('simulation-canvas');
    if (visualizer) {
        visualizer.addEventListener('mousemove', (e) => {
            const rect = visualizer.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            // Move the blur effect based on mouse position
            // This adds a premium "interactive" feel
            const bgBlur = visualizer.querySelector('::after'); // This won't work directly on pseudo-element via JS easily without vars
            visualizer.style.setProperty('--mouse-x', `${x}px`);
            visualizer.style.setProperty('--mouse-y', `${y}px`);
        });
    }

    // Scroll Reveal for Feature Cards
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.feature-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease-out';
        observer.observe(card);
    });
});
