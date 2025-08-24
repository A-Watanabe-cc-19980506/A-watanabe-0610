// タイトル部分をゆっくり表示
window.addEventListener('DOMContentLoaded', () => {
  const titleEl = document.querySelector('.top_text');
  setTimeout(() => {
    titleEl.classList.remove('top_text_before');
    titleEl.classList.add('top_text_after');
  }, 500);
});

//  ● と 丸の中の文字 はロード時にゆっくり
window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    document.querySelectorAll('.title_bg1').forEach(el => el.classList.add('ball_1'));
    document.querySelectorAll('.title_bg2').forEach(el => el.classList.add('ball_2'));
    document.querySelectorAll('.title_bg3').forEach(el => el.classList.add('ball_3'));
    document.querySelectorAll('.ballmozi').forEach(el => el.classList.add('ballmozi_after'));
  }, 300); 
});

// 本文(.bun) はスクロールが起きたらゆっくり
const revealAllBun = () => {
  document.querySelectorAll('.bun').forEach(el => el.classList.add('bun_after'));
};

window.addEventListener('scroll', revealAllBun, { once: true, passive: true });

//スライド画像切り替え
const slides = document.querySelectorAll('.kirikae');
const dots = document.querySelectorAll('.select_button');

function showSlide(i) {
  slides.forEach((s, idx) => s.classList.toggle('kirikae_hide', idx !== i));
  dots.forEach((d, idx) => d.style.transform = (idx === i) ? 'scale(1.2)' : 'scale(1)');
}
dots.forEach((d, i) => d.addEventListener('click', () => showSlide(i)));


// ハンバーガーメニュー
const navInput   = document.getElementById('nav-input');
const navContent = document.getElementById('nav-content');
const navClose   = document.getElementById('nav-close');

navContent.style.position   = "fixed";
navContent.style.top        = "0";
navContent.style.left       = "0";
 // 画面幅
navContent.style.width      = "100vw";     

navContent.style.maxWidth   = "420px";  
navContent.style.minWidth   = "240px"; 
navContent.style.height     = "10%";      
navContent.style.transition = "transform 0.3s ease";
navContent.style.transform  = "translateX(-105%)"; 

// スライドのエフェクト
navInput.addEventListener('change', () => {
  if (navInput.checked) {
    //スライド表示
    navContent.style.transform = "translateX(0)";
    navClose.style.display = "block";
    navClose.style.opacity = "0.4";
  } else {
    //スライド隠す
    navContent.style.transform = "translateX(-105%)";
    navClose.style.display = "none";
  }
});

// メニューを押したら閉じる
navContent.querySelectorAll('a').forEach(a => {
  a.addEventListener('click', () => {
    navInput.checked = false;
    navInput.dispatchEvent(new Event('change'));
  });
});