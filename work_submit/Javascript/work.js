//トップ画像のタイトル文字のアニメーション実装
//1.タイトルの要素を取得
const replaceClass = (element,top_text_before,top_text_after) =>{
    if(!element) return; //elementがnullまたはundefinedの時は何もしない。
    if(top_text_before === top_text_after) return; //同じクラスの時は何もしない

    element.classList.remove(top_text_before);
    element.classList.add(top_text_after);
}
 //2.関数を定義してロード後にクラス名を書き換えるイベントを付与
document.addEventListener('DOMContentLoaded',() => {
    const element = document.getElementById('toptextAfter');
    if(element){
        replaceClass(element,'top_text_before','top_text_after');
    }
}); 

//タイトル図形と見出しを時間差で表示させるアニメーションの実装

//1.図形を時間差表示
const titleCircle1 = document.getElementById('titleBg1');

window.addEventListener('load',()=>{
    titleCircle1.classList.add('bg_color_1');
});

const titleCircle2 = document.getElementById('titleBg2');

window.addEventListener('load',()=>{
    titleCircle2.classList.add('bg_color_2');
});

const titleCircle3 = document.getElementById('titleBg3');

window.addEventListener('load',()=>{
    titleCircle3.classList.add('bg_color_3');
});

//2.見出しを時間差表示
const titleElement1 = document.getElementById('circleTitle1');

window.addEventListener('load',()=>{
    titleElement1.classList.add('circle_title_after1');
});

const titleElement2 = document.getElementById('circleTitle2');

window.addEventListener('load',()=>{
    titleElement2.classList.add('circle_title_after2');
});

const titleElement3 = document.getElementById('circleTitle3');

window.addEventListener('load',()=>{
    titleElement3.classList.add('circle_title_after3');
});

//メインの説明文のスクロールイベントの実装
const explainArea = document.getElementsByClassName('content_text');

window.addEventListener('scroll',()=>{
    for(let i = 0; i < explainArea.length; i++){
        const explain = explainArea[i];
        const rect = explain.getBoundingClientRect();

        if(rect.top < window.innerHeight && rect.bottom > 0){
            explain.classList.add('content_text_after');
        }
    }
});

// 果物紹介の欄をボタンで内容を切り替える機能を実装
//  1.ボタンとスライド要素を取得
const orengeButton = document.getElementsByClassName('select_1')[0];
const grapeButton = document.getElementsByClassName('select_2')[0];
const strawberryButton = document.getElementsByClassName('select_3')[0];

const slides = document.getElementsByClassName('slider_div');

// 2.スライドを表示する関数を定義
const showSlide = (index) => {
    for(let p = 0; p < slides.length; p++){
        slides[p].classList.add('slider_div_hide');
    }
        slides[index].classList.remove('slider_div_hide');
};


// 3.ボタンクリックした際に切り替える機能を実装
orengeButton.addEventListener('click',()=> showSlide(0));
grapeButton.addEventListener('click',()=> showSlide(1));
strawberryButton.addEventListener('click',()=> showSlide(2));