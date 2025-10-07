document.addEventListener('DOMContentLoaded', () => {
    const favIcon = document.querySelector('.fav_icon');

    if (!favIcon) return;

    let isProcessing = false;

    favIcon.addEventListener('click', () => {
        if (isProcessing) return;
        isProcessing = true;

        const productId = favIcon.dataset.productId;
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const isFav = favIcon.classList.contains('fav_on');

        fetch(`/products/${productId}/favorite`, {
            method: isFav ? 'DELETE' : 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(res => {
            if (!res.ok) throw new Error('Network error');
            return res.json();
        })
        .then(data => {
            if (data.status === 'added') {
                favIcon.classList.remove('fav_off');
                favIcon.classList.add('fav_on');
            } else if (data.status === 'removed') {
                favIcon.classList.remove('fav_on');
                favIcon.classList.add('fav_off');
            }
        })
        .catch(err => {
            console.error('Fetch error:', err);
        })
        .finally(() => {
            isProcessing = false;
        });
    });
});
