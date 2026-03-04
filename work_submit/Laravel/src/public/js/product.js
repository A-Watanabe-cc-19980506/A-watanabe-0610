let isProcessing = false;
document.querySelectorAll('.favorite-btn').forEach(el => {
    el.addEventListener('click', async () => {
        if (isProcessing) return;
        isProcessing = true;
        const storeUrl = el.dataset.storeUrl;
        const deleteUrl = el.dataset.deleteUrl;
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const isFavorited = el.classList.contains('is-favorited');
        try {
            const response = await fetch(isFavorited ? deleteUrl : storeUrl, {
                method: isFavorited ? 'DELETE' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                }
            });

            if (!response.ok) {
                throw new Error('HTTP error ' + response.status);
            }

            const result = await response.json();

            if (result.status === 'added') {
                el.classList.add('is-favorited');
            } else if (result.status === 'removed') {
                el.classList.remove('is-favorited');
            }

        } catch (error) {
            console.error('favorite error:', error);
            alert('通信エラーが発生しました');
        } finally {
            isProcessing = false;
        }
    });
});
