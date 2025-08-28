// タイトル部分をゆっくり表示
window.addEventListener('DOMContentLoaded', () => {
  const titleEl = document.querySelector('.top_text');
  setTimeout(() => {
    titleEl.classList.remove('top_text_before');
    titleEl.classList.add('top_text_after');
  }, 500);
});

//  ● と 丸の中の文字 はロード時に時間差で表示
window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    document.querySelectorAll('.title_bg1').forEach(el => el.classList.add('ball_1'));
    document.querySelectorAll('.ballcharacter').forEach(el => el.classList.add('ballcharacter_after'));
  }, 300); 
});

window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    document.querySelectorAll('.title_bg2').forEach(el => el.classList.add('ball_2'));
    document.querySelectorAll('.ballcharacter').forEach(el => el.classList.add('ballcharacter_after'));
  }, 600); 
});

window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    document.querySelectorAll('.title_bg3').forEach(el => el.classList.add('ball_3'));
    document.querySelectorAll('.ballcharacter').forEach(el => el.classList.add('ballcharacter_after'));
  }, 900); 
});




// 本文(.main character) はスクロールが起きたらゆっくり
const revealAllmaincharacter = () => {
  document.querySelectorAll('.maincharacter').forEach(el => el.classList.add('maincharacter_after'));
};

window.addEventListener('scroll', revealAllmaincharacter, { once: true, passive: true });

//スライド画像切り替え
const slides = document.querySelectorAll('.change');
const dots = document.querySelectorAll('.select_button');

function showSlide(i) {
  slides.forEach((s, idx) => s.classList.toggle('change_hide', idx !== i));
  dots.forEach((d, idx) => d.style.transform = (idx === i) ? 'scale(1.2)' : 'scale(1)');
}
dots.forEach((d, i) => d.addEventListener('click', () => showSlide(i)));


// ハンバーガーメニュー
const navInput   = document.getElementById('nav-input');
const navContent = document.getElementById('nav-content');

const navClose   = document.getElementById('nav-close');


navInput.addEventListener('change', () => {
  if (navInput.checked) {
    navContent.classList.add('active');
  } else {
    navContent.classList.remove('active');
  }
});

// スライド
navInput.addEventListener('change', () => {
  if (navInput.checked) {

    navContent.style.transform = "translateX(0)";
    navClose.style.display = "block";
    navClose.style.opacity = "0.4";
  } else {

    navContent.style.transform = "translateX(-105%)";
    navClose.style.display = "none";
  }
});

navContent.querySelectorAll('a').forEach(a => {
  a.addEventListener('click', () => {
    navInput.checked = false;
    navInput.dispatchEvent(new Event('change'));
  });
});