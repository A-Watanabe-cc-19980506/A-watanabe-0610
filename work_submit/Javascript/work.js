// ハンバーガーメニュー
window.addEventListener('load', () => {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.mobile_nav_position');
    const overlay = document.querySelector('.overlay');
    const toggleMenu = () => {
        navLinks.classList.toggle('active');
        overlay.classList.toggle('active');
    };
    hamburger.addEventListener('click', toggleMenu);
    navLinks.addEventListener('click', toggleMenu)
    overlay.addEventListener('click', toggleMenu);
});
// 果物のある生活, サブタイトル, アニメーション
window.addEventListener('load', () => {
    document.querySelector('.top_text_design').animate(
        [
            { opacity: 0 },
            { opacity: 1 }
        ],
        {
            duration: 1000,
            fill: 'forwards'
        }
    );
    document.querySelector('.circle_color_health').animate(
        [
            { opacity: 0 },
            { opacity: 1 }
        ],
        {
            duration: 1000,
            fill: 'forwards'
        }
    );
    document.querySelector('.circle_color_beauty').animate(
        [
            { opacity: 0 },
            { opacity: 1 }
        ],
        {
            duration: 2000,
            fill: 'forwards'
        }
    );
    document.querySelector('.circle_color_gift').animate(
        [
            { opacity: 0 },
            { opacity: 1 }
        ],
        {
            duration: 3000,
            fill: 'forwards'
        }
    );
});
//リンク先調整,果物のある生活, テキスト, スクロール, アニメーション
const offset = 40;
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
        e.preventDefault();
        const targetId = anchor.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        const elementPosition = targetElement.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - offset;
        window.scrollTo({
            top: offsetPosition,
            behavior: 'auto'
        });
    });
});
const targetElement = document.getElementById('life_link');
const triggerScrollPosition = targetElement.offsetTop - offset;
const animatedElements = new Set();
const handleScrollAnimation = () => {
    const scrollY = window.scrollY || window.pageYOffset;
    if (scrollY >= triggerScrollPosition) {
        ['.box_text_health', '.box_text_beauty', '.box_text_gift'].forEach(selector => {
            const el = document.querySelector(selector);
            if (el && !animatedElements.has(selector)) {
                el.animate(
                    [
                        { opacity: 0 },
                        { opacity: 1 }
                    ],
                    {
                        duration: 3000,
                        fill: 'forwards'
                    }
                );
                animatedElements.add(selector);
            }
        });
        if (animatedElements.size === 3) {
            window.removeEventListener('scroll', handleScrollAnimation);
        }
    }
};
window.addEventListener('scroll', handleScrollAnimation);
// 果物紹介, ボタン対応設定
const buttons = document.querySelectorAll('.select_button_design');
const contents = document.querySelectorAll('.select_button_effect');
buttons.forEach(button => {
    button.addEventListener('click', () => {
        const target = button.getAttribute('data_target');
        contents.forEach(content => {
            content.classList.remove('active');
        });
        const targetContent = document.getElementById(target);
        if (targetContent) {
            targetContent.classList.add('active');
        }
    });
});

