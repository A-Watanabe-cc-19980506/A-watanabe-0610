//top
const maintext = document.getElementsByClassName('top_text')[0];
maintext.classList.add('top_text_after');
console.log(maintext); //top_text_afterを追加

//JS③円のアニメーション
const round = document.getElementsByClassName('title_bg');
round[0].classList.add('bg_color_1')
round[1].classList.add('bg_color_2')
round[2].classList.add('bg_color_3')
console.log(round); //丸の背景を追加

//JS③文字フェードイン

const texts = document.querySelectorAll('.content_text'); //本文

//IntersectionObserverを使う
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add('content_text_after');
    }
  });
}, {
  threshold: 0.5  // 画面に50%見えたら
});

texts.forEach((text) => {
  observer.observe(text);
});


//ここからギャラリー切り替えJS⑤

//button取得
const buttons = document.querySelectorAll('.select_button');
//ギャラリー取得
const galleries = document.querySelectorAll('.slider_div');

//クリックイベント
buttons.forEach((button,i)=>{
  button.addEventListener("click", () =>{
   
    // 全部非表示にする
    galleries.forEach(gallery => {
      gallery.classList.add('slider_div_hide');
    });

    // 押されたボタンに対応するギャラリーだけ表示
    galleries[i].classList.remove('slider_div_hide');
  });
})


//ここからハンバーガーアニメーション

 //ハンバーガーのメニューを取得
const menu_lists = document.getElementsByClassName('global_link');
console.log (menu_lists) //345番が対象

// チェックボックス
const navInput = document.getElementById('nav-input');

// 各メニューリンクを押したら、チェックを外す
menu_lists[3].addEventListener('click', () => {
  navInput.checked = false;
});

menu_lists[4].addEventListener('click', () => {
  navInput.checked = false;
});

menu_lists[5].addEventListener('click', () => {
  navInput.checked = false;
});
