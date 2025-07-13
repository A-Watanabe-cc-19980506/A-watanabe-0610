window.addEventListener('DOMContentLoaded', function () {
    const heart = document.getElementById('fav_icon');
    if (heart) {
        heart.addEventListener('click', function () {
            heart.classList.toggle('active');
        });
    }
});