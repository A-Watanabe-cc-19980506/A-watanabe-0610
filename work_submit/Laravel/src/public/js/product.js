document.addEventListener('DOMContentLoaded', () => {
    const likeButton = document.querySelector('.material-symbols-outlined');

    likeButton.addEventListener('click', () => {
        // 'fav_on'クラスの有無でいいね状態を切り替え
        likeButton.classList.toggle('fav_on');
        // 非同期通信（Fetch API）
        const response = await fetch(`/favorites/${product}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
        });

        const data = await response.json();

        // サーバーへのAPIリクエスト
        try {
            const response = await fetch(`/favorites/${product}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    // 必要に応じてCSRFトークンを追加
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            // サーバーの応答チェック（200-299以外はエラー）
            if (!response.ok) {
                throw new Error('サーバーエラーが発生しました');
            }

            // ボタンの表示を更新
            e.currentTarget.classList.toggle('fav_on');
            console.log('いいね成功');

        } catch (error) {
            // 通信エラーやサーバーエラーをここでハンドリング
            console.error('いいね失敗:', error);
            alert('いいねの処理に失敗しました。時間をおいて再度お試しください。');
        }
    })
});

// document.addEventListener('DOMContentLoaded', () => {
//     const likeButton = document.querySelector('.like-button');

//     likeButton.addEventListener('click', () => {
//         // 'liked'クラスの有無でいいね状態を切り替え
//         likeButton.classList.toggle('liked');

//         let currentCount = parseInt(countSpan.textContent);

//         if (likeButton.classList.contains('liked')) {
//             // いいねした時の処理
//             countSpan.textContent = currentCount + 1;
//         } else {
//             // いいねを取り消した時の処理
//             countSpan.textContent = currentCount - 1;
//         }
//     });
// });