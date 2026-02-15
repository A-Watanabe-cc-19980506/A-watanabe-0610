document.addEventListener('DOMContentLoaded', () => {
    const likeButton = document.querySelector('.like-button');
    const countSpan = likeButton.querySelector('.count');

    likeButton.addEventListener('click', () => {
        // 'liked'クラスの有無でいいね状態を切り替え
        likeButton.classList.toggle('liked');

        let currentCount = parseInt(countSpan.textContent);

        if (likeButton.classList.contains('liked')) {
            // いいねした時の処理
            countSpan.textContent = currentCount + 1;
        } else {
            // いいねを取り消した時の処理
            countSpan.textContent = currentCount - 1;
        }
    });
});