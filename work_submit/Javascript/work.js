const boxOrange = document.getElementById('box-orange');
const boxGrape = document.getElementById('box-grape');
const boxStrawberry = document.getElementById('box-strawberry');
const btnOrange = document.getElementById('orange');
const btnGrape = document.getElementById('grape');
const btnStrawberry = document.getElementById('strawberry');

// ハンバーガーメニュー クローズ
const navCheckbox = document.getElementById('input_nav');
const navLinks = document.querySelectorAll('.grobal_anchor');

navLinks.forEach(link => {
    link.addEventListener('click', () => {
        navCheckbox.checked = false;
    });
});

// 説明テキストフェードイン
    window.addEventListener('scroll', function() {
        const items = document.querySelectorAll('.indication_area');
        const firstItem = items[0]; // 最初の要素を取得
    
        //.itemのオフセットの高さを取得
        const targetTop = firstItem.offsetTop;
        // 画面内に入った瞬間に表示される
        const windowHeight = window.innerHeight;
    
        if (window.scrollY + windowHeight > targetTop) {
        // 全てのitemにクラスshowを追加
        items.forEach(item => {
            item.classList.add('show');
        });
        }
    });

// 紹介エリア 切り替え
btnOrange.addEventListener("click",function(){
    boxOrange.classList.remove("slider_div_hide");
    boxGrape.classList.add("slider_div_hide");
    boxStrawberry.classList.add("slider_div_hide");
})
btnGrape.addEventListener("click",function(){
    boxOrange.classList.add("slider_div_hide");
    boxGrape.classList.remove("slider_div_hide");
    boxStrawberry.classList.add("slider_div_hide");
})
btnStrawberry.addEventListener("click",function(){
    boxOrange.classList.add("slider_div_hide");
    boxGrape.classList.add("slider_div_hide");
    boxStrawberry.classList.remove("slider_div_hide");
})