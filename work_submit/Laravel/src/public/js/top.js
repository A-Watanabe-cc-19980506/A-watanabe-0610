function limitText(text, maxLength) {
    return text.length > maxLength
        ? text.substring(0, maxLength) + "…"
        : text;
}

const tabList = document.getElementsByClassName('tab_label');
const listContent = document.getElementById('list_content');
const favoriteContent = document.getElementById('favorite_content');
const categoryContent = document.getElementById('category_content');

tabList[0].addEventListener('click', function(){
    listContent.style.display = 'block';
    favoriteContent.style.display = 'none';
    categoryContent.style.display = 'none';
});

tabList[1].addEventListener('click', function(){
    listContent.style.display = 'none';
    favoriteContent.style.display = 'block';
    categoryContent.style.display = 'none';

    loadFavorites(); 
});

tabList[2].addEventListener('click', function(){
    listContent.style.display = 'none';
    favoriteContent.style.display = 'none';
    categoryContent.style.display = 'block';
});

async function loadFavorites() {

    const res = await fetch('/api/favorites');
    const favorites = await res.json();

    if (favorites.length === 0) {
        favoriteContent.innerHTML = "<p>お気に入り登録されている商品はありません。</p>";
        return;
    }

    let html = '';
    let count = 0;

    favorites.forEach(fav => {
        const p = fav.product;

        if (count % 3 === 0) {
            html += `<div class="triple_div_parent">`;
        }

        html += `
            <div class="triple_div_child">
                <a class="product_link" href="/products/${p.id}">
                    <div class="product_list_div">
                        <div class="product_upper">
                            <img src="/storage/${p.image_path}" class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span class="product_name">${limitText(p.name, 4)}</span>&nbsp;&nbsp;
                            <span class="product_price">¥${Number(p.price).toLocaleString()}</span>
                        </div>
                    </div>
                </a>
            </div>
        `;

        if (count % 3 === 2 || count === favorites.length - 1) {
            html += `</div>`;
        }

        count++;
    });

    favoriteContent.innerHTML = html;
}
