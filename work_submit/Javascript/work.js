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

document.querySelector(`.text_color`).animate(
	[
		{ opacity: 0 },
		{ opacity: 1 }
	],
	{
		duration: 1000,
		fill: 'forwards'
	}
);

document.querySelector(`.box_title_health`).animate(
	[
		{ opacity: 0 },
		{ opacity: 1 }
	],
	{
		duration: 1000,
		fill: 'forwards'
	}
);

    document.querySelector(`.box_title_beauty`).animate(
	[
		{ opacity: 0 },
		{ opacity: 1 }
	],
	{
		duration: 2000,
		fill: 'forwards'
	}
);

document.querySelector(`.box_title_gift`).animate(
	[
		{ opacity: 0 },
		{ opacity: 1 }
	],
	{
		duration: 3000,
		fill: 'forwards'
	}
);


        document.addEventListener('DOMContentLoaded', () => {
            const triggerScrollPosition = 100;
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
        



function adjustImageHeight() {
	var textElement = document.getElementById(".introduction_text");
	var imageElement = document.querySelector(".photo_img");
}

window.onload = adjustImageHeight;
window.onresize = adjustImageHeight;



document.addEventListener('DOMContentLoaded', function() {
    var buttons = document.querySelectorAll('.button_design');
    var contents = document.querySelectorAll('.button_effect');

    buttons.forEach(function(button) {
        button.addEventListener('click', function() {
            var target = button.getAttribute('data_target');

            
            contents.forEach(function(content) {
                content.classList.remove('active');
            });

            var targetContent = document.getElementById(target);
            if (targetContent) {
                targetContent.classList.add('active');
            }
        });
    });
});