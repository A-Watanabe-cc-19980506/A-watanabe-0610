document.addEventListener("DOMContentLoaded",()=>{
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const favBtn = document.querySelectorAll(".favorite-btn");

    
    favBtn.forEach(btn => {         //ボタンを１つずつ処理
        btn.addEventListener("click",async() => {
            if (btn.disabled) return;      //無効だったら何もしない
            btn.disabled = true;

            const productId = btn.dataset.productId;
            const url = `/favorites/${productId}`;

            try{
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
                
            }catch(error){
                console.error("お気に入り処理でエラー",error)
            
            }finally{  // 最後に必ず行う処理
                // 連打クリックの抑止
                btn.disabled = false;
            }
        });
    });
});