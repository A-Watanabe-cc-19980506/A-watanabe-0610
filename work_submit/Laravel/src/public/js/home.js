document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('input[name="tab_item"]');

    const map = {
        list: 'list_content',
        favorite: 'favorite_content',
        category: 'category_content'
    };

    function switchTab() {
        document.querySelectorAll('.tab_content').forEach(el => {
            el.classList.remove('active');
        });

        const checked =document.querySelector('input[name="tab_item"]:checked');

        if (!checked) return;
        
        const targetId = map[checked.id];
        const target = document.getElementById(targetId);
        if (target) {
            target.classList.add('active');
        }
    }
    switchTab();

    radios.forEach(radio => {
        radio.addEventListener('change', switchTab);
    });
});


