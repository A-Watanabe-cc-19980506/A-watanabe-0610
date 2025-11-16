alert('alertを表示');

const training = (x,y,z) => {
    return x * y * z;
}
training(1,2);
console.log(training(1,2,3));


const result = document.getElementsByClassName('work_a');
console.log(result[0].innerText);


const targetElement = document.querySelectorAll('p')[3];
targetElement.style.display = 'none';

const targetDiv = document.getElementById('target_div');

const changeColor = () => {
    targetDiv.style.backgroundColor = 'blue';
};
    targetDiv.addEventListener('click', changeColor);
