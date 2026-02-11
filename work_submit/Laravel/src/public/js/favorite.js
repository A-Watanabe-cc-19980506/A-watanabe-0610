document.addEventListener('DOMContentLoaded', () => {
    const favIcon = document.getElementById('fav_icon');

    if (favIcon) {

        const productId = favIcon.dataset.productId;
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content');

        favIcon.addEventListener('click', async () => {
            const isFavorited = favIcon.dataset.favorited === 'true';

            const response = await fetch(`/favorites/${productId}`, {
                method: isFavorited ? 'DELETE' : 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                },
            });

            if (!response.ok) {
                alert('お気に入り処理失敗');
                return;
            }

            // 見た目切り替え
            favIcon.classList.toggle('fav_on');
            // 状態を更新
            favIcon.dataset.favorited = (!isFavorited).toString();
        });
    }

    const loginBtn = document.getElementById('need_login_btn');

    if (!loginBtn) return;

    loginBtn.addEventListener('click', () => {
        alert('購入するにはログインが必要です。');
    });

});
