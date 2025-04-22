//見出しと図形を時間差で表示させる機能
window.addEventListener('load',() =>{
    //1.図形の要素とクラスの対応
    const shapes = [
        {id:'titleBg1',className:'bg_color1'},
        {id:'titleBg2',className:'bg_color2'},
        {id:'titleBg3',className:'bg_color3'},
    ];
    //2.見出しの要素とクラスを対応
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

//「果物のある生活」にある説明文をスクロールされたら表示される機能を実装
//1.テキストの要素を取得
const explainArea = document.querySelectorAll('.content_scroll');

//2.スクロールのイベントを追加する（特定の要素が画面内に入ったらクラスを追加する）
window.addEventListener('scroll',() => {
    for(const element of explainArea){
        const explainRect = element.getBoundingClientRect(); //取得範囲を自動で計算するメソッド

        if(explainRect.top <= window.innerHeight && explainRect.bottom > 0){
            explainArea.forEach(item =>item.classList.add('content_scroll_after'));
            break;//最初のコンテンツ要素が入ったらループ処理を終了
        }
    }
});

//「果物紹介」にあるスライドの要素をボタンを押すことでその要素を切り替える機能を実装
//1.スライドとボタンの要素を取得
const slideDiv = document.querySelectorAll('.slide_div');
const slideButton = document.querySelectorAll('.button');

//2.ボタンをクリックしたらスライドを切り替えるイベントを実装
slideButton.forEach((btn,index) => {
    btn.addEventListener('click',() => {
        //非表示クラスを持たない表示クラスを取得して、非表示クラスを追加する関数
        document.querySelector('.slide_div:not(.slide_div_hide)')?.classList.add('slide_div_hide');
        //非表示クラスを削除する関数（[index]で自動的に番号を割り当て）
        slideDiv[index].classList.remove('slide_div_hide');
        console.log('click succses');
    });
});

//ハンバーガーメニューをクリックしたらリンクがでてクリックしたら自動的に閉じる機能の実装
//1.エラー回避としてDOMから読み取る処理
document.addEventListener("DOMContentLoaded",() =>{
    const body = document.body;

    //2.ハンバーガーメニューを開閉する関数
    const openHam= () => body.classList.toggle("active");

//3.ハンバーガーメニューと背景のグレーアウト化、リンクをクリックしたらメニューを開閉するイベント
    const hamOpen = document.querySelector('#ham_open');
    const overLay = document.querySelector('#overlay');
    const contentAll = document.querySelectorAll('#ham_content a');

    hamOpen.addEventListener("click",openHam);
    overLay.addEventListener("click",openHam);
    contentAll.forEach(link =>
        link.addEventListener('click',openHam)
    );
    console.log('OK')
});
