document.addEventListener('DOMContentLoaded', () => {
            const tabLabels = document.querySelectorAll('.tab_label');
            const tabContents = document.querySelectorAll('.tab_content');

            tabLabels.forEach(label => {
                label.addEventListener('click', () => {
                    tabLabels.forEach(label => label.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    label.classList.add('active');

                    const targetContentId = label.getAttribute('for') + '_content';
                    const targetContentElement = document.getElementById(targetContentId);
                    if (targetContentElement) {
                        targetContentElement.classList.add('active');
                    }
                });
            });

            if (tabLabels.length > 0) {
                tabLabels[0].click();
            }
        });