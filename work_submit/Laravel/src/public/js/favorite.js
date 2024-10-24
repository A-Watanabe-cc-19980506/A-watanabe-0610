function favorite(productId) {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (!csrfMeta) {
        console.error('CSRF token meta tag not found');
        return;
    }
    const csrfToken = csrfMeta.getAttribute('content');

    fetch(`/user/favorite/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log(data);

        const favoriteBtn = document.querySelector(`.favorite-btn[data-product-id="${productId}"]`);

        if (data.status === 'added') {
            favoriteBtn.classList.add('favorited');
        } else {
            favoriteBtn.classList.remove('favorited');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}


