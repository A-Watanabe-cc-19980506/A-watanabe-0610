document.addEventListener('DOMContentLoaded', () => {
    // タブ切り替え
    initializeTabs();
});


// ユーザートップ画面 タブ切り替えの初期設定
function initializeTabs() {
    // タブの一覧を取得
    const tabList = document.querySelectorAll('.tab_label');
    // 各コンテンツを取得
    const contents = document.querySelectorAll('#list_content, #favorite_content, #category_content');

    // コンテンツの表示/非表示切り替え
    tabList.forEach(tab => {
        tab.addEventListener('click', () => {
            // 一度すべて非表示
            contents.forEach(content => content.classList.add('hidden'));

            // 対応するcontentだけ表示
            const targetId = tab.dataset.target;
            const targetElement = document.getElementById(targetId);
            targetElement.classList.remove('hidden');
        });
    });
}
