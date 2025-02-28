const text = document.querySelectorAll('.content_text_health');

function doSomething() {
    const scroll = window.scrollY;
    const windowHeight = window.innerHeight;
    for(let texts of text){
        const targetPos = texts.getBoundingClientRect().top + scroll;
        if (scroll > targetPos - windowHeight) {
            texts.classList.add('content_text_health_after');
        }
    }
    
}

window.addEventListener('scroll', () => {
    doSomething();
});