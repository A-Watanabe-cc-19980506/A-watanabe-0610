// 文字が出てくるexplain_area

const obs = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
    }
    });
},
{
    threshold: 0.2// 要素がどれだけ見えたら表示するか
});
document.querySelectorAll('.explain_area').forEach(el => obs.observe(el));
// 文字が出てくるexplain_area