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





// ボタンと非表示にする要素を取得
const select_2 = document.getElementsByClassName('select_2')[0];
const slider_div = document.getElementsByClassName('slider_div')[1];

// ボタンクリック時のイベントリスナーを設定
select_2.addEventListener('click', () => {
    // 要素の表示状態を切り替える
    if (slider_div.style.display === 'none' || slider_div.style.display === '') {
        slider_div.style.display = 'flex';
    }
});


const select_1 = document.getElementsByClassName('select_1')[0];
const slider_div = document.getElementsByClassName('slider_div')[0];


select_1.addEventListener('click', () => {
    if (slider_div.style.display === 'none' || slider_div.style.display === '') {
        slider_div.style.display = 'flex';
    }
});








