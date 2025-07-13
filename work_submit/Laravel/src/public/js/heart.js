window.addEventListener('DOMContentLoaded', function () {
    const heart = document.getElementById('fav_icon');
    if (!heart) return;

    let isProcessing = false; 

    heart.addEventListener('click', function (e) {
        e.preventDefault();

        if (isProcessing) return; 
        isProcessing = true;     

        const productId = heart.dataset.productId;

        fetch(`/products/${productId}/favorite`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'added') {
                heart.style.color = 'red';
                heart.classList.add('fav_on');
            } else {
                heart.style.color = '#aaa';
                heart.classList.remove('fav_on');
            }
        })
        .catch(error => {
            console.error('error:', error);
        })
        .finally(() => {
            isProcessing = false; 
        });
    });
});
