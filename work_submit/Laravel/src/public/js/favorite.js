document.addEventListener('DOMContentLoaded', () => {
    initializeFavIcon();
});


// 商品詳細画面 お気に入りボタンの初期設定
function initializeFavIcon() {
    // お気に入りボタンを取得
    const favBtn = document.querySelector('#fav_icon');

    // お気に入りボタンがnullなら未ログイン状態であるため、処理終了
    if (!favBtn) {
        return;
    }

    favBtn.addEventListener('click', async () => {

        // 連打防止チェック disabledがtrueなら処理中であるため中断させる
        if (favBtn.dataset.disabled === 'true') {
            return;
        }

        // クリック時の要素取得
        const hiddenProduct = document.querySelector('#hidden_product_id');
        const productId = hiddenProduct.dataset.productId;
        // URLやリクエストメソッドの決定
        const isFavorited = favBtn.classList.contains('fav_on');
        const method = isFavorited ? 'DELETE' : 'POST';
        const url = `/products/${productId}/favorite`;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // 処理中はお気に入りボタンを非活性化する
        favBtn.dataset.disabled = true;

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
                // お気に入りボタンのクラスの有無を切り替え
                favBtn.classList.toggle("fav_on");
            } else {
                // 404エラーや500エラー等
                alert(`エラーが発生しました。(Code: ${response.status}, ${response.statusText})`);
            }

        } catch (e) {
            // ネットワークエラー
            console.error('Favorite Fetch Error:', e);
            alert('通信エラーが発生しました。');

        } finally {

            // 処理が成功しても失敗しても、お気に入りボタンの非活性化を解除する
            favBtn.dataset.disabled = false;
        }
    });
}
