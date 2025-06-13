window.addEventListener('DOMContentLoaded', () => {
    const topText = document.querySelector('.top_text');
    if (topText) {
        setTimeout(() => {
            topText.classList.remove('top_text_before'); 
            topText.classList.add('top_text_after');
        }, 500); 
    }
});

window.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('.content_text');

    function fadeInOnScroll() {
        const windowHeight = window.innerHeight;
        elements.forEach(el => {
            const rect = el.getBoundingClientRect();
            if (rect.top < windowHeight - 100) {
                el.classList.add('content_text_after');
            }
        });
    }

    window.addEventListener('scroll', fadeInOnScroll);

    fadeInOnScroll();
})
document.addEventListener("DOMContentLoaded", () => {
    const titles = document.querySelectorAll(".circle_title");

    titles.forEach((el, index) => {
        el.classList.remove(`circle_title_after${index + 1}`);
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const index = Array.from(titles).indexOf(entry.target);
                entry.target.classList.add(`circle_title_after${index + 1}`);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.5
    });

    titles.forEach(el => observer.observe(el));
});

const sliders = document.querySelectorAll('.slider_div');
const buttons = document.querySelectorAll('.select_button');

buttons.forEach((button, index) => {
    button.addEventListener('click', () => {
        sliders.forEach((slider, sIndex) => {
            slider.classList.toggle('slider_div_hide', index !== sIndex);
        });
        buttons.forEach((btn, bIndex) => {
            btn.style.transform = bIndex === index ? 'scale(1.5)' : 'scale(1)';
            btn.style.transition = 'transform 0.3s';
        });
    });
});

if (sliders.length > 0) {
    sliders.forEach((slider, idx) => {
        slider.classList.toggle('slider_div_hide', idx !== 0);
    });
    buttons.forEach((btn, idx) => {
        btn.style.transform = idx === 0 ? 'scale(1.5)' : 'scale(1)';
    });
}

const sendButton = document.querySelector('.form_button');
if (sendButton) {
    sendButton.addEventListener('click', () => {
        alert('送信ボタンが押されました。\n実際の送信処理はここに実装してください。');
    });
}