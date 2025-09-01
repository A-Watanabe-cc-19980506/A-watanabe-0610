document.addEventListener('DOMContentLoaded', () => {
    const favIcon = document.getElementById('fav_icon');
    if (!favIcon) return;

    let isProcessing = false;

    favIcon.addEventListener('click', () => {
        if (isProcessing) return;
        isProcessing = true;

        const productId = favIcon.dataset.productId;
        const favId = favIcon.dataset.favoriteId;
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const isFav = favIcon.classList.contains('fav_on');

        fetch(isFav ? `/favorites/${favId}` : '/favorites', {
            method: isFav ? 'DELETE' : 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: isFav ? null : JSON.stringify({ product_id: productId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'added') {
                favIcon.classList.remove('fav_off');
                favIcon.classList.add('fav_on');
                favIcon.dataset.favoriteId = data.favorite_id;
            } else if (data.status === 'removed') {
                favIcon.classList.remove('fav_on');
                favIcon.classList.add('fav_off');
                favIcon.dataset.favoriteId = '';
            }
        })
        .finally(() => { isProcessing = false; });
    });
});