// ページの読み込みが完了した後に実行される
window.addEventListener('load', function () {
    // HTML要素を取得
    const element = document.querySelector('.top_text');

    // クラスを追加
    element.classList.add('visible');
});

var isScrolling = false;
var textContents = document.querySelectorAll('.text_contents');

// スクロールが発生したときに実行する関数
function handleScroll() {
    if (!isScrolling) {
        // スクロールが発生したときに実行する処理
        textContents.forEach(function (element) {
            element.classList.add('text_contents_after');
        });

        isScrolling = true;
    }

    // 一定時間経過後にスクロールの状態をリセットする
    setTimeout(function () {
        isScrolling = false;
    }, 500); // 0.5秒後にリセット
}

// スクロールの動きを監視する
document.addEventListener('scroll', handleScroll);



// windowがロードされた時の処理
window.addEventListener('load', function () {
    // タイトルにクラスを追加
    var titleCircle = document.querySelector('.title_circle');
    titleCircle.classList.add('log_after1');

    // アニメーション
    var contents = document.querySelectorAll('.title_log');
    contents.forEach(function (content, index) {
        var className = '';
        switch (index) {
            case 0:
                className = 'log_health';
                break;
            case 1:
                className = 'log_beauty';
                break;
            case 2:
                className = 'log_present';
                break;
        }
        content.classList.add(className);
    });

    // 2番目と3番目のタイトルにクラスを追加
    var titleCircle2 = document.querySelectorAll('.title_circle')[1];
    var titleCircle3 = document.querySelectorAll('.title_circle')[2];
    titleCircle2.classList.add('log_after2');
    titleCircle3.classList.add('log_after3');
});


// ハンバーガーメニューの開閉の処理をしたい
document.addEventListener("DOMContentLoaded", function () {
    var navInput = document.getElementById("nav_input");
    var navOpen = document.getElementById("nav_open");
    var navClose = document.getElementById("nav_close");
    var navContents = document.getElementById("nav_contents");

    navOpen.addEventListener("click", function () {
        navInput.checked = true;
        navContents.style.transform = "translateX(0%)";
        navClose.style.display = "block";
        navClose.style.opacity = "0.5";
        document.body.style.overflow = "hidden"; 
    });

    navClose.addEventListener("click", function () {
        navInput.checked = false;
        navContents.style.transform = "translateX(-105%)";
        navClose.style.display = "none";
        navClose.style.opacity = "0";
        document.body.style.overflow = ""; 
    });

    var links = document.querySelectorAll('.nav_link');

    links.forEach(function (link) {
        link.addEventListener('click', function () {
            navInput.checked = false;
            navContents.style.transform = "translateX(-105%)";
            navClose.style.display = "none";
            navClose.style.opacity = "0";
            document.body.style.overflow = ""; 
        });
    });
});




document.querySelector('.select_1').addEventListener('click', function () {
    // 全てのスライドを非表示にする
    document.querySelectorAll('.slide_gallery').forEach(slide => {
        slide.classList.remove('active');
    });
    // クリックされたボタンに対応するスライドを表示する
    document.querySelector('.slide_gallery:nth-child(1)').classList.add('active');
});

document.querySelector('.select_2').addEventListener('click', function () {
    document.querySelectorAll('.slide_gallery').forEach(slide => {
        slide.classList.remove('active');
    });
    document.querySelector('.slide_gallery:nth-child(2)').classList.add('active');
});

document.querySelector('.select_3').addEventListener('click', function () {
    document.querySelectorAll('.slide_gallery').forEach(slide => {
        slide.classList.remove('active');
    });
    document.querySelector('.slide_gallery:nth-child(3)').classList.add('active');
});

document.addEventListener("DOMContentLoaded", function () {
    var navInput = document.getElementById("nav_input");
    var navOpen = document.getElementById("nav_open");
    var navClose = document.getElementById("nav_close");
    var navContents = document.getElementById("nav_contents");

    navOpen.addEventListener("click", function () {
        navInput.checked = true;
        navContents.style.transform = "translateX(0%)";
        navClose.style.display = "block";
        navClose.style.opacity = "0.5";
    });

    navClose.addEventListener("click", function () {
        navInput.checked = false;
        navContents.style.transform = "translateX(-105%)";
        navClose.style.display = "none";
        navClose.style.opacity = "0";
    });
});











