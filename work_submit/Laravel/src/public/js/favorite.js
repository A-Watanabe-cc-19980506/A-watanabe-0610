document.addEventListener('DOMContentLoaded', function() {

    const favoriteIcon = document.getElementById('favorite_icon');

    if (!favoriteIcon) {
        console.warn('Favorite icon element (#fav_icon) not found. This might be expected if the user is not logged in.');
        return;
    }

    let isFetching = false;

    favoriteIcon.addEventListener("click", async () => { //処理を非同期で行う
        if (isFetching) {
            return; 
        }

        isFetching = true;
        favoriteIcon.classList.add('is-fetching');//処理中のクラス

        try {
            const productId = favoriteIcon.dataset.productId;//商品IDを取得
            const requestUrl = favoriteIcon.dataset.favoriteUrl;//リクエストを送る先のURLを取得

            const response = await fetch(requestUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ product_id: productId })//商品IDをJSON形式に変換
            });

            if (response.ok) {
                const data = await response.json();//JSONの応答データをJS形式に変換
                if (data.status === 'added') {
                    favoriteIcon.classList.add('is-favorited');
                } else if (data.status === 'removed') {
                    favoriteIcon.classList.remove('is-favorited');
                } else {
                    alert('お気に入り状態の更新に失敗しました。');
                }
            } else {
                alert('お気に入り処理中にエラーが発生しました。');
            }
        } catch (error) {
            alert('お気に入り処理中に予期せぬエラーが発生しました。');
        } finally {
            isFetching = false;
            favoriteIcon.classList.remove('is-fetching');
        }
    });
});