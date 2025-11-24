window.addEventListener('load', () => {
  revealHeroText();
  animateFeatureIcons();
  initGallerySwitcher();
  initScrollFadeIn();
  initDrawerCloseOnLink();
});

function revealHeroText() {
  const heroTexts = document.getElementsByClassName('heroText');
  if (!heroTexts.length) return;

  const target = heroTexts[0];
  target.classList.remove('hero-hidden');
  target.classList.add('hero-visible');
}

function animateFeatureIcons() {
  const circles = document.getElementsByClassName('iconCircle');
  const titles = document.getElementsByClassName('featureIcon');
  if (circles.length < 3 || titles.length < 3) return;
  circles[0].classList.add('iconAccentA');
  circles[1].classList.add('iconAccentB');
  circles[2].classList.add('iconAccentC');
  titles[0].classList.add('featureIcon--fast');
  titles[1].classList.add('featureIcon--middle');
  titles[2].classList.add('featureIcon--slow');
}

function initGallerySwitcher() {
  const panels = document.getElementsByClassName('galleryPanel');
  const dots = document.getElementsByClassName('galleryTrigger');
  const HIDE_CLASS = 'panelHidden';

  if (panels.length < 3 || dots.length < 3) return;

  const showPanel = (index) => {
    for (let i = 0; i < panels.length; i++) {
      if (i === index) {
        panels[i].classList.remove(HIDE_CLASS);
      } else {
        panels[i].classList.add(HIDE_CLASS);
      }
    }
  };

  dots[0].addEventListener('click', () => showPanel(0));
  dots[1].addEventListener('click', () => showPanel(1));
  dots[2].addEventListener('click', () => showPanel(2));
}

function initScrollFadeIn() {
  const onScroll = () => {
    const first = document.querySelector('.fadeText');
    if (!first) return;

    const rect = first.getBoundingClientRect();
    const vh = window.innerHeight;

    if (rect.top > 0 && rect.top < vh) {
      const all = document.querySelectorAll('.fadeText');
      all.forEach((el) => el.classList.add('fadeText--visible'));
      window.removeEventListener('scroll', onScroll);
    }
  };

  window.addEventListener('scroll', onScroll);
  onScroll(); 
}

function initDrawerCloseOnLink() {
  const navItems = document.getElementsByClassName('navItem');
  const toggle = document.getElementById('drawerToggle');

  if (!toggle || !navItems.length) return;
  for (let i = 3; i < navItems.length; i++) {
    navItems[i].addEventListener('click', () => {
      toggle.checked = false;
    });
  }
}