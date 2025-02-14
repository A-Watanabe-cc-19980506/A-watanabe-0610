
const result = document.getElementsByClassName('work_a');
console.log(result);

const sampleText = document.getElementById('sample_text');
sampleText.classList.add('red_text');

const element = document.getElementById("namber2");
element.remove();

const btn = document.getElementById("showAlert");
btn.addEventListener('click', () => {
alert('ボタンをクリックしました');
});

// 関数を定義
const changeText = (target,text) => {
    target.innerHTML = text;
    }  
    // 変数を定義
    const targetObject = document.getElementById('target_text');
    // clickイベントを付与
    targetObject.addEventListener('click', () => {
     changeText(targetObject,'after')
}, false);

// 関数を定義
const changeColor = () => {
    }
    // 変数を定義
    const targetDiv = document.getElementById('target_div');
    // clickイベントを付与
    targetDiv.addEventListener();