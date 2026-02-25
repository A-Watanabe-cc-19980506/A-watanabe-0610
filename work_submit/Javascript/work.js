document.addEventListener("DOMContentLoaded", function() {
    const leftElements = document.querySelectorAll('.fade-in-left');
    setTimeout(() => {
        leftElements.forEach(el => el.classList.add('show'));
    }, 200);

    const isMobile = window.innerWidth <= 768;
    const marginValue = isMobile ? "-350px" : "-150px";

    const observerOptions = {
        root: null,
        threshold: 0.1, 
        rootMargin: `0px 0px ${marginValue} 0px`
    };

    const scrollObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                scrollObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const upElements = document.querySelectorAll('.fade-in-up');
    upElements.forEach(el => scrollObserver.observe(el));

    const allDots = document.querySelectorAll('.dot');
    allDots.forEach(dot => {
        dot.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            document.querySelectorAll('.introduction-card').forEach(c => c.classList.remove('active'));
            document.querySelectorAll('.dot').forEach(d => d.classList.remove('active'));
            const targetCard = document.getElementById(targetId);
            if(targetCard) targetCard.classList.add('active');
            this.classList.add('active');
        });
    });

    const hamburger = document.getElementById('js-hamburger');
    const header = document.querySelector('.header');
    const mask = document.getElementById('js-mask');

    const toggleMenu = () => {
        if(hamburger) hamburger.classList.toggle('is-active');
        if(header) header.classList.toggle('is-active');
        if(mask) mask.classList.toggle('is-active');
    };

    if(hamburger) hamburger.addEventListener('click', toggleMenu);
    
    if(mask) mask.addEventListener('click', toggleMenu);

    const menuLinks = document.querySelectorAll('.header-anchor');
    menuLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (header && header.classList.contains('is-active')) {
                toggleMenu();
            }
        });
    });
});