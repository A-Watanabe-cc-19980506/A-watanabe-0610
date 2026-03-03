document.addEventListener("DOMContentLoaded",()=>{
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const favBtn = document.querySelectorAll(".favorite-btn");

    
    favBtn.forEach(btn => {         //ボタンを１つずつ処理
        btn.addEventListener("click",async() => {
            if (btn.disabled) return;      //無効だったら何もしない

            const productId = btn.dataset.productId;
            const url = `/favorites/${productId}`;

            const response = await fetch(url,{
                method:'POST',
                // ヘッダー指定
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':csrf
                }
            });
            const data = await response.json();
            btn.classList.toggle('active');
        });
    });
});