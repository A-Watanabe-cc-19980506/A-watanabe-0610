// ハンバーガーメニュー
document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.mobile_header_position');
    const overlay = document.querySelector('.overlay');
    const toggleMenu = () => {
        navLinks.classList.toggle('active');
        overlay.classList.toggle('active');
    };
    hamburger.addEventListener('click', toggleMenu);
    navLinks.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);
});
// リンク先調整
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
        e.preventDefault();
        const targetId = anchor.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        const offset = 40; 
        const elementPosition = targetElement.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - offset;
        window.scrollTo({
            top: offsetPosition,
            behavior: 'auto'
        });
    });
});
// 果物のある生活, サブタイトル, アニメーション
window.addEventListener('load', () => {
    document.querySelector('.top_text_design').animate(
        [
            { opacity: 0 },
            { opacity: 1 }
        ],
        {
            duration: 1000,
            fill: 'forwards'
        }
    );
});
window.addEventListener('load', () => {
    document.querySelector('.bg_color_health').animate(
        [
            { opacity: 0 },
            { opacity: 1 }
        ],
        {
            duration: 1000,
            fill: 'forwards'
        }
    );
});
window.addEventListener('load', () => {
    document.querySelector('.bg_color_beauty').animate(
        [
            { opacity: 0 },
            { opacity: 1 }
        ],
        {
            duration: 2000,
            fill: 'forwards'
        }
    );
});
window.addEventListener('load', () => {
    document.querySelector('.bg_color_gift').animate(
        [
            { opacity: 0 },
            { opacity: 1 }
        ],
        {
            duration: 3000,
            fill: 'forwards'
        }
    );
});
// 果物のある生活, テキスト, スクロール, アニメーション
    const targetElement = document.getElementById('life_link');
//アニメーションのトリガーをlife_linkに指定して取得
    const offset = 40;
//スクロール位置のオフセットを40下に設定
    const triggerScrollPosition = targetElement.offsetTop - offset;
//トリガー位置の計算　40下に行くように調整
    const animatedElements = new Set();
//アニメーションが適用された要素を追跡するセットの作成
    const handleScrollAnimation = () => {
//関数の設定 handleScrollAnimation を定義
        const scrollY = window.scrollY || window.pageYOffset;
//現在のスクロール位置の取得
        if (scrollY >= triggerScrollPosition) {
//現在のスクロール位置が、トリガーの位置に達したかの確認
            const elements = [
                { selector: '.box_text_health', added: false },
                { selector: '.box_text_beauty', added: false },
                { selector: '.box_text_gift', added: false }
            ];
//アニメーションを適用する要素のリスト
            elements.forEach(element => {
//リスト内の要素に対してループ処理
                const el = document.querySelector(element.selector);
//指定されたセレクタと一致する要素を取得
                if (el && !animatedElements.has(element.selector)) {
//要素が存在し、まだアニメーションが適用されていない要素の処理を実行
                    el.animate(
//要素に対してのアニメーションの適用
                        [
                            { opacity: 0 },
                            { opacity: 1 }
                        ],
                        {
                            duration: 3000,
                            fill: 'forwards'
                        }
                    );
//0~1に3000ミリ秒かけて現れる
                }
            });
            if (animatedElements.size === 3) {
//アニメーションが3つの要素にすべて適用されたかの確認
                window.removeEventListener('scroll', handleScrollAnimation);
//アニメーションがすべての要素に適用された場合、スクロールイベントのリスナーの削除
            }
        }
    };
    window.addEventListener('scroll', handleScrollAnimation);
//スクロールイベントリスナーの追加
// 果物紹介, ボタン対応設定
const buttons = document.querySelectorAll('.select_button_design');
const contents = document.querySelectorAll('.select_button_effect');
buttons.forEach(button => {
    button.addEventListener('click', () => {
        const target = button.getAttribute('data_target');
        contents.forEach(content => {
            content.classList.remove('active');
        });
        const targetContent = document.getElementById(target);
        if (targetContent) {
            targetContent.classList.add('active');
        }
    });
});
