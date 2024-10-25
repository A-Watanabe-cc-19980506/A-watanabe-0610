document.addEventListener("DOMContentLoaded", function () {
    const listContent = document.getElementById('list_content');
    const favoriteContent = document.getElementById('favorite_content');
    const categoryContent = document.getElementById('category_content');
    
    const radioButtons = document.querySelectorAll('input[name="radio"]');

    // 初期状態の設定
    function setInitialState() {
        const checkedRadio = document.querySelector('input[name="radio"]:checked');
        if (checkedRadio) {
            // 選択されたラジオボタンに応じて表示を切り替え
            if (checkedRadio.id === 'list') {
                listContent.style.display = "block";
                favoriteContent.style.display = "none";
                categoryContent.style.display = "none";
            } else if (checkedRadio.id === 'favorite') {
                listContent.style.display = "none";
                favoriteContent.style.display = "block";
                categoryContent.style.display = "none";
            } else if (checkedRadio.id === 'category') {
                listContent.style.display = "none";
                favoriteContent.style.display = "none";
                categoryContent.style.display = "block";
            }
        }
    }
    setInitialState();

    radioButtons.forEach(function (radio) {
        radio.addEventListener('change', function () {
            if (this.id === 'list') {
                listContent.style.display = "block";
                favoriteContent.style.display = "none";
                categoryContent.style.display = "none";
            } else if (this.id === 'favorite') {
                listContent.style.display = "none";
                favoriteContent.style.display = "block";
                categoryContent.style.display = "none";
            } else if (this.id === 'category') {
                listContent.style.display = "none";
                favoriteContent.style.display = "none";
                categoryContent.style.display = "block";
            }
        });
    });
});

