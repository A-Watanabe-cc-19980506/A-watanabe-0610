document.addEventListener("DOMContentLoaded", function () {
    function setupButtons(buttonSelector, contentSelector) {
        const buttons = document.querySelectorAll(buttonSelector);
        const contents = document.querySelectorAll('.select_area');

        buttons.forEach((button) => {
            button.addEventListener('click', function () {
                contents.forEach(content => content.classList.remove('active'));
                document.querySelector(contentSelector).classList.add('active');
            });
        });
    }

    setupButtons('.ora_col_button', '.slide_mikan');
    setupButtons('.gra_col_button', '.slide_budou');
    setupButtons('.aka_col_button', '.slide_itigo');
});