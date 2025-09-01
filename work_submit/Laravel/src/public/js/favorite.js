document.addEventListener("DOMContentLoaded", () =>{
    const favBtns= document.querySelectorAll(".favorite-btn");

    favBtns.forEach(btn =>{
        btn.addEventListener("click", async() =>{
            if (btn.disabled) return;
            
            btn.disabled = true;
            const productId = btn.id;
            const isFavorite = btn.classList.contains("fav_on");
            const url = `/favorite/${productId}`;
            const method = isFavorite ? "DELETE" : "POST";
           
            try{
                const response = await fetch(url, {
                    method,
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Accept": "application/json",
                        "Content-Type": "application/json",
                    },
                });
                if (response.ok) {
                    btn.classList.toggle("fav_on");
                    btn.classList.toggle("fav_off");
                } else {
                    console.error("お気に入り処理に失敗しました");
                }
            }catch(error){
                console.error("通信エラー:", error);
            }finally {
                btn.disabled = false;
            }
        });
    });
});