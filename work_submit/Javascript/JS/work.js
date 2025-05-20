/*   トップテキスト   */
const topText = document.getElementsByClassName('top_text');
topText[0].classList.add('top_text_after');
/**/
document.querySelectorAll('#nav-content a').forEach(link => {
  link.addEventListener('click', () => {
    document.getElementById('nav-input').checked = false;
  });
});
/*   果物のある生活   */
/*タイトル */
const circleTitle = document.getElementsByClassName('circle_title');
circleTitle[0].classList.add('circle_title_after1');
circleTitle[1].classList.add('circle_title_after2');
circleTitle[2].classList.add('circle_title_after3');
/*まる*/
const titleBg = document.getElementsByClassName('title_bg');
titleBg[0].classList.add('bg_color_1')
titleBg[1].classList.add('bg_color_2')
titleBg[2].classList.add('bg_color_3')

window.onload = () => {
  const circles = document.querySelectorAll('.circle_title');

  circles.forEach((circle, index) => {
    setTimeout(() => {
      circle.classList.add('show');
    }, index * 3000); 
  });
};
/*文章*/
window.addEventListener('scroll', function(){
  const scroll = window.scrollY;
  const windowHeight = window.innerHeight;
  const boxes = document.querySelectorAll('.content_text');

  boxes.forEach(function(box) {
    const distanceToBox = box.offsetTop;
    if(scroll + windowHeight > distanceToBox) {
      box.classList.add('content_text_after');
    }
  });
});


/*   果物紹介   */
/*ボタン*/

window.addEventListener('DOMContentLoaded', () => {
  // 初期設定。サイトが表示されたときにオレンジだけが見えるようクラス名を付ける
  document.querySelectorAll('.slider_div_1').forEach(slider => slider.classList.add('on'));
  document.querySelectorAll('.slider_div_2').forEach(slider => slider.classList.remove('on'));
  document.querySelectorAll('.slider_div_3').forEach(slider => slider.classList.remove('on'));
});

window.addEventListener('DOMContentLoaded', () => {
  // オレンジのボタン
  const orangeButtons = document.querySelectorAll('.select_1');
  orangeButtons.forEach(button => {
    button.addEventListener('click', () => {
      // 自分含めすべてのスライダーから「on」クラスを削除
      document.querySelectorAll('.slider_div_1, .slider_div_2, .slider_div_3').forEach(
        slider => slider.classList.remove('on')
      );
      // 自分のスライダーだけに「on」クラスを追加
      document.querySelectorAll('.slider_div_1').forEach(slider => slider.classList.add('on'));
    });
  }); 

  const grapeButtons = document.querySelectorAll('.select_2');
  grapeButtons.forEach(button => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.slider_div_1, .slider_div_2, .slider_div_3').forEach(
        slider => slider.classList.remove('on')
      );

      document.querySelectorAll('.slider_div_2').forEach(slider => slider.classList.add('on'));
    });
  }); 

  const strawberryButtons = document.querySelectorAll('.select_3');
  strawberryButtons.forEach(button => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.slider_div_1, .slider_div_2, .slider_div_3').forEach(
        slider => slider.classList.remove('on')
      );

      document.querySelectorAll('.slider_div_3').forEach(slider => slider.classList.add('on'));
    });
  });
});
