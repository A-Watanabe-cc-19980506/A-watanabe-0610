let isProcessing = false;

function favorite() {
    const favIcon = document.getElementById('fav_icon');
    if (!favIcon || isProcessing) return;

    isProcessing = true;

    const isFavorited = favIcon.classList.contains('fav_on');
    const url = favIcon.dataset.toggleUrl;
    const csrfToken = favIcon.dataset.csrfToken;

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            _method: isFavorited ? 'DELETE' : 'POST'
        })
    })
    .then(response => {
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        return response.json();
    })
    .then((data) => {
        console.log("★通信成功！サーバー返答：", data);
        if (data.status === 'added') {
            favIcon.classList.add('fav_on');
        } else if (data.status === 'removed') {
            favIcon.classList.remove('fav_on');
        }
    })
    .catch(error => {
        console.error('お気に入り登録エラー:', error);
        alert('通信エラーが発生しました。');
    })
    .finally(() => {
        isProcessing = false;
    });
}

window.favorite = favorite;

document.addEventListener('DOMContentLoaded', () => {
    const favIcon = document.getElementById('fav_icon');
    if (favIcon) {
        favIcon.addEventListener('click', favorite);
    }
});
