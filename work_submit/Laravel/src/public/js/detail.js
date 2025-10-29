document.addEventListener('DOMContentLoaded', () => {

    // 商品詳細画面 レイアウトの高さ調整
    adjustLayoutHeight();

});

// ヘッダーの高さを引いた残りの画面にメインコンテンツを広げる
function adjustLayoutHeight() {
    const elementHeight = document.querySelector('.top_area_small').offsetHeight;
    const container = document.getElementById("container");
    container.style.height = 'calc(100% - ' + elementHeight + 'px)';
}
