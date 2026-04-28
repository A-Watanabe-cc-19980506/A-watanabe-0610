document.querySelectorAll('.global_anchor').forEach(link => {
    link.addEventListener('click', () => {
        document.getElementById('nav-input').checked = false;
    });
});

const pageAppear = () => {
    document.querySelectorAll('.content_text').forEach(targetText => {
        targetText.classList.add('content_text_after');
    });
};
const options = {
    root: null,
    rootMargin: "0px",
    threshold: 0.5,
};
const callback = (entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            pageAppear();
            observer.unobserve(entry.target);
        }
    });
};
const observer = new IntersectionObserver(callback, options);
document.querySelectorAll('.content_child').forEach(page => {
    observer.observe(page);
});

const fruit = document.getElementsByClassName('slider_div');
const btn = document.getElementsByClassName('select_button');
btn[0].addEventListener('click', () => {
    fruit[0].classList.remove('slider_div_hide')
    fruit[1].classList.add('slider_div_hide')
    fruit[2].classList.add('slider_div_hide')
});
btn[1].addEventListener('click', () => {
    fruit[0].classList.add('slider_div_hide')
    fruit[1].classList.remove('slider_div_hide')
    fruit[2].classList.add('slider_div_hide')
});
btn[2].addEventListener('click', () => {
    fruit[0].classList.add('slider_div_hide')
    fruit[1].classList.add('slider_div_hide')
    fruit[2].classList.remove('slider_div_hide')
});