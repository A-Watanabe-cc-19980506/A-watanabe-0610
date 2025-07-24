let isProcessing = false;

function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
}

export function initFavoriteButtons() {
    const favIcons = document.querySelectorAll('.fav_icon');
    if (!favIcons.length) return;

    favIcons.forEach(favIcon => {
        favIcon.addEventListener('click', function () {
            if (isProcessing) return;
            isProcessing = true;

            const isFavorited = this.classList.contains('fav_on');
            const toggleUrl = this.dataset.toggleUrl;

            fetch(toggleUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-XSRF-TOKEN': getCookie('XSRF-TOKEN'),
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                },
                credentials: 'include',
                body: JSON.stringify({
                    action: isFavorited ? 'remove' : 'add'
                })
            })
            .then(response => {
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                return response.json();
            })
            .then(data => {
                if (data.status === 'added') {
                    this.classList.add('fav_on');
                } else if (data.status === 'removed') {
                    this.classList.remove('fav_on');
                }
                location.reload();
            })
            .catch(error => {
                console.error('通信エラー:', error);
                alert('通信エラーが発生しました');
            })
            .finally(() => {
                isProcessing = false;
            });
        });
    });
}
