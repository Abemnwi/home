/* 
    assets/js/app.js
    Handles interactive frontend logic (modals, dismissals, minor animations)
*/

document.addEventListener('DOMContentLoaded', () => {
    // Basic interaction for alerts (snooze/dismiss)
    const alertButtons = document.querySelectorAll('.alert-action');
    
    alertButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const type = this.dataset.action; // 'snooze' or 'dismiss'
            const row = this.closest('tr') || this.closest('.alert-item');
            
            if (row) {
                row.style.opacity = '0.5';
                row.style.transform = 'scale(0.98)';
                row.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    row.remove();
                    // In a real scenario, this would trigger an AJAX call to the backend
                }, 300);
            }
        });
    });

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.glass-card').forEach(card => {
        card.style.opacity = '0'; // default state before animation
        observer.observe(card);
    });
});
