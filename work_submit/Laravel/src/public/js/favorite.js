document.addEventListener("DOMContentLoaded", () => {
    const favBtns = document.querySelectorAll(".favorite-btn");

    favBtns.forEach(btn => {
        btn.addEventListener("click", async () => {
            if (btn.disabled) return;
            btn.disabled = true;

            const productId = btn.id;
            const url = `/products/${productId}/favorite`;

            try {
                const response = await fetch(url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Accept": "application/json"
                    }
                });

                if (response.ok) {
                    btn.classList.toggle("fav_on");
                    btn.classList.toggle("fav_off");
                } else {
                    console.error("お気に入り処理に失敗しました");
                }
            } catch (error) {
                console.error("通信エラー:", error);
            } finally {
                btn.disabled = false;
            }
        });
    });
});

