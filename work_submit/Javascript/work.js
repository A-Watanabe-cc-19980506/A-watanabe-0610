const delay = document.querySelectorAll('.in');
const change = new IntersectionObserver((see) => {
    see.forEach(saw => {
        if (saw.isIntersecting) {
            saw.target.classList.add('get');
        }
    });
});
delay.forEach(low => {
    change.observe(low);
})


const big = document.querySelectorAll('.wall');
const small = document.querySelectorAll('.maru');
small.forEach((la, hit) => {
    la.addEventListener('click', () => {
        big.forEach(homelun => homelun.classList.remove('high'));
        big[hit].classList.add('high');
    })
})


document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.getElementById('hamburger');
    const menu = document.getElementById('right');
    const mask = document.getElementById('mask');
    hamburger.addEventListener('click', () => {
        menu.classList.toggle('active');
        mask.classList.add('active');
        hamburger.classList.add('active');
    });
    mask.addEventListener('click', () => {
        menu.classList.remove('active');
        mask.classList.remove('active');
        hamburger.classList.remove('active');
    });
    const rotten = document.querySelectorAll('#right a');
    rotten.forEach(link => {
        link.addEventListener('click', () => {
            menu.classList.remove('active');
            mask.classList.remove('active');
            hamburger.classList.remove('active');
        })
    })
});