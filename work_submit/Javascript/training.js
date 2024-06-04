const result = document.getElementById('work_a');
console.log(result);

const sampleText = document.getElementById('sample_text');
sampleText.classList.add('red_text');

const sampleText2 = document.getElementById('sample_text2');
sampleText2.classList.add('none_text');

const changeColor = (change,color) => {
    change.style.backgroundColor = color;
}
const targetDiv = document.getElementById('target_div');
targetDiv.addEventListener('click',() => {
    changeColor(targetDiv,'blue');
}, false);