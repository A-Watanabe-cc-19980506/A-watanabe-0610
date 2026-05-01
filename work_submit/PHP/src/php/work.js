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

const fruits = document.querySelectorAll('.slider_div');
const buttons = document.querySelectorAll('.select_button');
buttons.forEach((btn, index) => {
    btn.addEventListener('click', () => {
        fruits.forEach(fruit => fruit.classList.add('slider_div_hide'));
        fruits[index].classList.remove('slider_div_hide');
    });
});