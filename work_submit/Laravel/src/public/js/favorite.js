const icon = document.getElementById("fav_icon");
let isTest = false;

if (icon) {
    const favorited = icon.dataset.favorited === "1";

    icon.style.fontVariationSettings =
        '"FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24';

    icon.style.color = favorited ? "red" : "black";

    icon.addEventListener("click", async () => {
        if (isTest) return;

        isTest = true;
        const token = document.querySelector('meta[name="csrf-token"]').content;

        const productId = icon.dataset.productId;
        const before = icon.dataset.favorited === "1";

        // 先に見た目だけ変える（速い）
        const after = !before;
        icon.dataset.favorited = after ? "1" : "0";
        icon.style.color = after ? "red" : "black";

        try {
            const url = `/favorites/${productId}`;

            const response = await fetch(url, {
                method: before ? "DELETE" : "POST",
                headers: {
                    "X-CSRF-TOKEN": token,
                    Accept: "application/json",
                },
            });

            const data = await response.json();

            // サーバー結果で確定
            icon.dataset.favorited = data.favorited ? "1" : "0";
            icon.style.color = data.favorited ? "red" : "black";
        } catch (error) {
            // 失敗したら元に戻す
            icon.dataset.favorited = before ? "1" : "0";
            icon.style.color = before ? "red" : "black";
            console.error("エラー", error);
        } finally {
            isTest = false;
        }
    });
}
