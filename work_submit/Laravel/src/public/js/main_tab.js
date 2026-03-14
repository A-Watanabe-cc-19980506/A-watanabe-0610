document.addEventListener('DOMContentLoaded', () => {
    const tabLinks = document.querySelectorAll('.tab_link');
    const tabContents = document.querySelectorAll('.tab_content');

    tabLinks.forEach((tabLink) => {
        tabLink.addEventListener('click', (e) => {
            e.preventDefault();

            const targetTab = tabLink.dataset.tab;
            // タブのactive削除
            tabLinks.forEach((link) => {
                link.classList.remove('active');
            });
            // タブコンテンツの非表示
            tabContents.forEach((content) => {
                content.classList.remove('active');
            });
            // クリックされたタブをactiveにする
            tabLink.classList.add('active');
            //対象コンテンツを表示
            const targetContent = document.getElementById(`tab-${targetTab}`);
            if (targetContent) {
                targetContent.classList.add('active');
            }
        });
    });
});