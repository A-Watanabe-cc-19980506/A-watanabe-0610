document.addEventListener('DOMContentLoaded',() => {
    
    let isProcessing = false;
    
    const btn = document.getElementById('fav_icon');

    if (btn) {

        const productId = btn.dataset.productId;
        const url = btn.dataset.url;

        const formData = new FormData();

        formData.append('product_id', productId);

        btn.addEventListener('click', () => {

            if (isProcessing) return;
            isProcessing = true;

            btn.disabled = true;

            const isActive = btn.classList.contains('active');

            if (isActive) {
                btn.classList.remove('active');
            } else {
                btn.classList.add('active');
            }

            fetch(url, {
                method: isActive ? 'DELETE' : 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(res => {
                if(!res.ok) throw new Error();
            })
            .catch(() => {

                if (isActive) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            })

            .then(() => {
                isProcessing =false;
            });
        });
    }

    const buyLink = document.getElementById('buyLink');
    
    if (!buyLink) return;

    buyLink.addEventListener('click', function (event) {
        
        if (!window.isLoggedIn) {
            event.preventDefault();
            alert('購入するにはログインが必要です。');
        }
    });
});
