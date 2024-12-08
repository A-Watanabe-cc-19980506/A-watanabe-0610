var tekist = 'これはテストです';
alert(tekist);
const sampleText = document.getElementById('work_a_2');
sampleText.classList.add('syokyo');

// 関数を定義
const changeColor = (colored) => {
    document.body.style.backgroundColor = colored;
}
// 変数を定義
const targetDiv = document.getElementById('target_div');
// clickイベントを付与
targetDiv.addEventListener('click',()=>{
    changeColor('green');
},false);