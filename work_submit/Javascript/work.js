//画面内進入で表示
const onceObserver = new IntersectionObserver(
    (entries, observer) => {
        entries.forEach((entry) => {
            if (entry.intersectionRatio >= 0.5) {
                entry.target.classList.add("content_text_after");
                observer.unobserve(entry.target); // 一度きりで監視解除
            }
        });
    },
    {
        root: document.querySelector("content_text_after"), // 親要素基準で判定します
        rootMargin: "0px",
        threshold: 0.5
    }
);
const content_text = document.getElementsByClassName("content_text");
Array.from(content_text).forEach((el) =>
    onceObserver.observe(el)
);

//画面切り替え グレープ
// ボタンと非表示にする要素を取得
const select_2 = document.getElementsByClassName('select_2')[0];
const slider_div = document.getElementsByClassName('slider_div');
// ボタンクリック時のイベントリスナーを設定
select_2.addEventListener('click', function () {
    slider_div[0].classList.add("slider_div_hide");
    slider_div[1].classList.remove("slider_div_hide");
    slider_div[2].classList.add("slider_div_hide");
});

const select_1 = document.getElementsByClassName('select_1')[0];
select_1.addEventListener('click', () => {
    slider_div[0].classList.remove("slider_div_hide");
    slider_div[1].classList.add("slider_div_hide");
    slider_div[2].classList.add("slider_div_hide");
});

const select_3 = document.getElementsByClassName('select_3')[0];
select_3.addEventListener('click', () => {
    slider_div[0].classList.add("slider_div_hide");
    slider_div[1].classList.add("slider_div_hide");
    slider_div[2].classList.remove("slider_div_hide");
});

// メニュー要素をすべて取得
const globalAnchors = document.querySelectorAll(".global_anchor");
// チェックボックスの要素を取得
const checkbox = document.getElementById('nav-input');
// メニュー要素を1つずつ処理
globalAnchors.forEach((globalAnchor) => {
    // メニュー要素がクリックされたら
    globalAnchor.addEventListener('click', () => {
        // チェックボックスのチェックを外す
        checkbox.checked = false;
    });
});

/**
 * Javascript(hands-on)
 * 背景色を変える
 */

// 対象のDOMを取得
const target = document.getElementById('color_chenge');

target.addEventListener("click", () => {
  target.style.backgroundColor = 'red';
});

// コンソールへの表示
const result = document.getElementsByClassName('work_a');
const text = result[0].textContent;
console.log(text);