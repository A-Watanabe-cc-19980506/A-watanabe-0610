window.addEventListener('scroll', function () {
    // 1. 動かしたい要素を「全部」取得する
    const targets = document.querySelectorAll('.fruits_life, .circle_title_1, .circle_title_2, .circle_title_3, .content_text, .content_text_2, .content_text3');

    // 2. 1つずつの要素に対してチェックを行う（forEach）
    targets.forEach(function (target) {
        const rect = target.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;

        // 画面の9割まで来たらクラスをつける
        if (rect < windowHeight * 0.9) {
            target.classList.add('is-visible');
        }
    });
});

// 読み込み時も同様に「全部」をチェック
window.addEventListener('load', function () {
    const targets = document.querySelectorAll('.fruits_life, .circle_title_1, .circle_title_2, .circle_title_3, .content_text_1, .content_text_2, .content_text_3');
    targets.forEach(function (target) {
        const rect = target.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;

        // 読み込んだ時点で画面内にあれば即表示
        if (rect < windowHeight) {
            target.classList.add('is-visible');
        }
    });
});