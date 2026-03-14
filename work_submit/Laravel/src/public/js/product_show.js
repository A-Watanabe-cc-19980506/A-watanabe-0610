
document.addEventListener('DOMContentLoaded', () => {
    const button = document.getElementById('favorite-button');

    //お気に入りボタンが存在しない場合は処理を中止
    if (!button) return;

    let isProcessing = false;

    button.addEventListener('click',async() => {
        //通信中は処理を中止(連打防止)
        if (isProcessing) return;

        //通信開始フラグ
        isProcessing = true;
        //ボタンのクリックを無効化
        button.disabled = true;

        //ボタンのdate属性から必要な情報を取得
        const productId = button.dataset.productId;//商品ID
        const favoriteId = button.dataset.favoriteId;//お気に入りID
        const isFavorite = button.dataset.isFavorite === '1';//お気に入り状態:'1'ならtrue,それ以外はfalse

        //POST,DELETEリクエストを送信するためにCSRFトークンをmetaタグから取得
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        let url = '';
        let method = '';

        //お気に入り状態に応じてURLとHTTPメソッドを設定
        if (isFavorite) {
            url = `/favorites/${favoriteId}`;
            method = 'DELETE';
        } else {
            url = '/favorites';
            method = 'POST';
        }

        try {
            //fetch APIを使用して非同期通信を行う
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: 
                method === 'POST' ? JSON.stringify({ product_id: productId }) : null
            });

            if (!response.ok) {
                throw new Error('通信に失敗しました');
            }

            const data = await response.json();

            //通信成功後、ボタンの表示とdata属性を更新
            if (method === 'POST') {
                button.dataset.isFavorite = '1';
                button.dataset.favoriteId = data.favorite_id;
                //赤色にする
                button.classList.add('is-favorite');
            } else {
                button.dataset.isFavorite = '0';
                button.dataset.favoriteId = '';
                //黒色に戻す
                button.classList.remove('is-favorite');
            }
            
        } catch (error) {
            alert('お気に入りの更新に失敗しました。');
            console.error(error);
        } finally {
            isProcessing = false;
            button.disabled = false;
        }
    });
});