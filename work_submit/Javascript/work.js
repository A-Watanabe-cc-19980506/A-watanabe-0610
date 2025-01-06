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

window.addEventListener('load', () =>{
    //1.図形の要素とクラスの対応
    const shapes = [
        {id:'titleBg1',className:'bg_color_1'},
        {id:'titleBg2',className:'bg_color_2'},
        {id:'titleBg3',className:'bg_color_3'},
    ];
    //2.見出しの要素とクラスの対応
    const titles = [
        {id:'circleTitle1',className:'circle_title_after1'},
        {id:'circleTitle2',className:'circle_title_after2'},
        {id:'circleTitle3',className:'circle_title_after3'},
    ];
    //3.図形を時間差で表示（クラスを追加）
    shapes.forEach(({id,className})=>{
        const element = document.getElementById(id);
        if(element){
            element.classList.add(className);
        }
    });
    //4.見出しを時間差で表示（クラスを追加）
    titles.forEach(({id,className})=>{
        const element = document.getElementById(id);
        if(element){
            element.classList.add(className);
        }
    });
});

//メインの説明文のスクロールイベントの実装
//1.要素を取得
const explainArea = document.getElementsByClassName('content_text');
//2.イベントを設定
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
//1.ボタンとスライド要素をすべて取得
const buttons = document.querySelectorAll('.select');
const slides = document.querySelectorAll('.slider_div');
//2.スライドを表示する関数を定義
const ShowSlide = (index) => {
    slides.forEach(slide =>slide.classList.add('slider_div_hide'));
    slides[index].classList.remove('slider_div_hide');
};
//3.ボタンクリックで切り替えるイベントを実装
buttons.forEach((button,index) =>{
    button.addEventListener('click',() =>ShowSlide(index));
});

//ハンバーガーメニュー表示の際、リンクを押したら自動的に閉じる処理を実装
document.addEventListener('DOMContentLoaded',() =>{
    //要素を取得
    const navInput = document.getElementById('nav-input'); //チェックボックス
    const navLinks = document.querySelectorAll('.grobal_anchor'); //各リンク
    //メニューを閉じる処理を実装
    navLinks.forEach(link => {
        link.addEventListener('click',()=>{
            navInput.checked = false;
        });
    });
});