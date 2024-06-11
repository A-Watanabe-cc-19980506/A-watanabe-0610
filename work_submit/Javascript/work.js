// ハンバーガーメニュー
document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.mobile_header_position');
    const overlay = document.querySelector('.overlay');
    const toggleMenu = () => {
        navLinks.classList.toggle('active');
        overlay.classList.toggle('active');
    };
    hamburger.addEventListener('click', toggleMenu);
    navLinks.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);
});
// リンク先調整
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
        e.preventDefault();
        const targetId = anchor.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        const offset = 40; 
        const elementPosition = targetElement.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - offset;
        window.scrollTo({
            top: offsetPosition,
            behavior: 'auto'
        });
    });
});
// 果物のある生活, サブタイトル, アニメーション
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
document.querySelector('.bg_color_health').animate(
    [
        { opacity: 0 },
        { opacity: 1 }
    ],
    {
        duration: 1000,
        fill: 'forwards'
    }
);
document.querySelector('.bg_color_beauty').animate(
    [
        { opacity: 0 },
        { opacity: 1 }
    ],
    {
        duration: 2000,
        fill: 'forwards'
    }
);
document.querySelector('.bg_color_gift').animate(
    [
        { opacity: 0 },
        { opacity: 1 }
    ],
    {
        duration: 3000,
        fill: 'forwards'
    }
);
// 果物のある生活, テキスト, スクロール, アニメーション
document.addEventListener('DOMContentLoaded', () => {
    const targetElement = document.getElementById('life_link');
    const offset = 40;
    const triggerScrollPosition = targetElement.offsetTop - offset;
    const animatedElements = new Set();
    const handleScrollAnimation = () => {
        const scrollY = window.scrollY || window.pageYOffset;
        if (scrollY >= triggerScrollPosition) {
            const elements = [
                { selector: '.box_text_health', added: false },
                { selector: '.box_text_beauty', added: false },
                { selector: '.box_text_gift', added: false }
            ];
            elements.forEach(element => {
                const el = document.querySelector(element.selector);
                if (el && !animatedElements.has(element.selector)) {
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
                    animatedElements.add(element.selector);
                }
            });
            if (animatedElements.size === 3) {
                window.removeEventListener('scroll', handleScrollAnimation);
            }
        }
    };
    window.addEventListener('scroll', handleScrollAnimation);
});
// 果物紹介, ボタン対応設定
document.addEventListener('DOMContentLoaded', () => {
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
});
