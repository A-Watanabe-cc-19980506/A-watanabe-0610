const btn = document.getElementById('favorite-btn');

if (btn) {
    btn.addEventListener('click', () => {
        const productId = btn.dataset.productId;

        fetch(`/favorites/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(res => res.json())
        .then(data => {
            btn.classList.toggle('active', data.favorited);
        });
    });
}



