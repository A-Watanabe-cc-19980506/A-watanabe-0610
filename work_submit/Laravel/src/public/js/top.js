// ボタン定義
const listBtn = document.getElementById('list');
const favoriteBtn = document.getElementById('favorite');
const categoryBtn = document.getElementById('category');

// 表示div定義
const list = document.getElementById('list_content');
const favorite = document.getElementById('favorite_content');
const category = document.getElementById('category_content');

// 一覧タブ表示
listBtn.addEventListener("click", () => {
    list.classList.remove("display_none");
    favorite.classList.add("display_none");
    category.classList.add("display_none");
});
// お気に入りタブ表示
favoriteBtn.addEventListener("click", () => {
    list.classList.add("display_none");
    favorite.classList.remove("display_none");
    category.classList.add("display_none");
});
// カテゴリタブ表示
categoryBtn.addEventListener("click", () => {
    list.classList.add("display_none");
    favorite.classList.add("display_none");
    category.classList.remove("display_none");
});