document.addEventListener('DOMContentLoaded', () => {
    const favBtn = document.getElementById('fav_button');
    if (!favBtn) return;

    const productId = document.getElementById('hidden_product_id').dataset.productId;
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let isSubmitting = false;

    favBtn.style.color = favBtn.dataset.liked === '1' ? 'red' : 'gray';

    favBtn.addEventListener('click', async () => {
        if (isSubmitting) return;
        isSubmitting = true;

        try {
            const isFav = favBtn.dataset.liked === '1';
            const method = isFav ? 'DELETE' : 'POST';

            const response = await fetch(`/product/${productId}/favorite`, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                }
            });

            if (response.ok) {
                favBtn.dataset.liked = isFav ? '0' : '1';
                favBtn.style.color = isFav ? 'gray' : 'red';
            }
        } catch (error) {

        } finally {
            isSubmitting = false;
        }
    });
});