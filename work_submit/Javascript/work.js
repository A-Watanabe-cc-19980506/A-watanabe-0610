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

// ギャラリー切り替える
const slider = document.getElementsByClassName('slider_div');
const button = document.getElementsByClassName('select_button');
    for (let j = 0; j < button.length; j++) {
        button[j].addEventListener('click',function() {
            for (let i = 0; i < slider.length; i++) {
                slider[i].classList.add('slider_div_hide');
            }
            slider[j].classList.remove('slider_div_hide');
        });
    }