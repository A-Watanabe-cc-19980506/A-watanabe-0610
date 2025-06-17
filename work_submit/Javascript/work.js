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
        el.classList.add(`circle_title_after${index + 1}`);
    });
});

const sliders = document.querySelectorAll('.slider_div');
const buttons = document.querySelectorAll('.select_button');

buttons.forEach((button, index) => {
    button.addEventListener('click', () => {

        sliders.forEach((slider, i) => {
            slider.classList.toggle('slider_div_hide', i !== index);
        });

        buttons.forEach((btn, i) => {
            btn.classList.toggle('selected', i === index);
        });
    });
});

buttons.forEach(button => {
    button.addEventListener('click', () => {
        buttons.forEach(btn => {
            btn.style.transform = '';
        });
        button.style.transform = 'scale(1.5)';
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
    const newButton = sendButton.cloneNode(true);
    sendButton.parentNode.replaceChild(newButton, sendButton);
}

document.addEventListener('DOMContentLoaded', () => {
    const navInput = document.getElementById('nav-input');
    const navLinks = document.querySelectorAll('#nav-content a');

    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navInput.checked = false;
        });
    });
});