let isProcessing = false;
function favorite() {
    const favIcon = document.getElementById('fav_icon');
    // 2度押し
    if (isProcessing) return;
    isProcessing = true;
    const isFavorited = favIcon.classList.contains('fav_on');
    const url = isFavorited
        ? favIcon.dataset.unfavoriteUrl
        : favIcon.dataset.favoriteUrl;
    const csrfToken = favIcon.dataset.csrfToken;
    fetch(url, {
        method: isFavorited ? 'DELETE' : 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({})
    })
        .then(response => response.json())
        .then(data => {
            favIcon.classList.toggle('fav_on');
        })
        .catch(error => {
            console.error('お気に入り登録エラー:', error);
        })
        .finally(() => {
            isProcessing = false; // 処理完了後に再度クリック許可
        });
}