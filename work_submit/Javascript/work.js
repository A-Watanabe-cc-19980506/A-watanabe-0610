//ハンバーガーメニュー
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.mobile_nav');
    const overlay = document.querySelector('.overlay');

    function toggleMenu() {
        navLinks.classList.toggle('active');
        overlay.classList.toggle('active');
    }

    hamburger.addEventListener('click', toggleMenu);
    navLinks.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);
});
//リンク先調整
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();

        const targetId = this.getAttribute('href').substring(1);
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
//果物のある生活,サブタイトル,アニメーション
document.querySelector(`.text_design`).animate(
	[
	    { opacity: 0 },
		{ opacity: 1 }
	],
	{
		duration: 1000,
		fill: 'forwards'
	}
);
document.querySelector(`.bg_color_health`).animate(
	[
		{ opacity: 0 },
		{ opacity: 1 }
	],
	{
		duration: 1000,
		fill: 'forwards'
	}
);
document.querySelector(`.bg_color_beauty`).animate(
	[
		{ opacity: 0 },
		{ opacity: 1 }
	],
	{
		duration: 2000,
		fill: 'forwards'
	}
);
document.querySelector(`.bg_color_gift`).animate(
	[
		{ opacity: 0 },
		{ opacity: 1 }
	],
	{
		duration: 3000,
		fill: 'forwards'
	}
);
//果物のある生活,テキスト,スクロール,アニメーション
document.addEventListener('DOMContentLoaded', () => {
    const targetElement = document.getElementById('lwf_link');
    const offset = 40;
    const triggerScrollPosition = targetElement.offsetTop - offset;
    const animatedElements = new Set();

    function handleScrollAnimation() {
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
    }
window.addEventListener('scroll', handleScrollAnimation);
});   
//果物紹介,ボタン対応設定
function adjustImageHeight() {
	const textElement = document.getElementsByClassName(".introduction_text");
	const imageElement = document.querySelector(".photo_img");
}
window.onload = adjustImageHeight;
window.onresize = adjustImageHeight;

document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.button_design');
    const contents = document.querySelectorAll('.button_effect');

    buttons.forEach(function(button) {
        button.addEventListener('click', function() {
            const target = button.getAttribute('data_target');
         
            contents.forEach(function(content) {
                content.classList.remove('active');
            });

            const targetContent = document.getElementById(target);
            if (targetContent) {
                targetContent.classList.add('active');
            }
        });
    });
});