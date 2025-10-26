document.addEventListener('DOMContentLoaded', () => {
    initializeFavIcon();
});


// 商品詳細画面 お気に入りアイコンの初期設定
function initializeFavIcon() {
    // お気に入りアイコンを取得
    const favBtn = document.querySelector('#fav_icon');

    // favBtnがnullなら未ログイン状態であるため、処理終了
    if (!favBtn) {
        return;
    }

    favBtn.addEventListener('click', async () => {
        // クリック時の要素取得
        const hiddenProduct = document.querySelector('#hidden_product_id');
        const productId = hiddenProduct.dataset.productId;
        // URLやリクエストメソッドの決定
        const isFavorited = favBtn.classList.contains('fav_on');
        const method = isFavorited ? 'DELETE' : 'POST';
        const url = `/products/${productId}/favorite`;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        try {
            const response = await fetch(
                // Fetchリクエストの実行
                url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
            });

            // レスポンスの処理
            if (response.ok) {
                // お気に入りアイコンのクラスの有無を切り替え
                favBtn.classList.toggle("fav_on");
            } else {
                // 404エラーや500エラー等
                showMessage(`エラーが発生しました。(Code: ${response.status}, ${response.statusText})`);
            }

        } catch (e) {
            // ネットワークエラー
            showMessage('通信エラーが発生しました。');
        }
    });
}
