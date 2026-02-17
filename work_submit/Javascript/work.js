// 全てのドットにクリックイベントをつける
const allDots = document.querySelectorAll('.dot');

allDots.forEach(dot => {
    dot.addEventListener('click', function() {
        const targetId = this.getAttribute('data-target');

        // 1. 全てのカードとドットから active を消す
        document.querySelectorAll('.introduction-card').forEach(c => c.classList.remove('active'));
        document.querySelectorAll('.dot').forEach(d => d.classList.remove('active'));

        // 2. IDが一致するカードと、クリックされたドットに active をつける
        document.getElementById(targetId).classList.add('active');
        this.classList.add('active');
    });
});