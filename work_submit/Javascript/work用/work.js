const text = document.querySelector('.content_text');

function doSomething() {
    const scroll = window.scrollY;
    const windowHeight = window.innerHeight;
    const targetPos = text.getBoundingClientRect().top + scroll;
    if (scroll > targetPos - windowHeight) {
        text.classList.add('content_text_after');
    }
}

text.addEventListener('scroll', doSomething());