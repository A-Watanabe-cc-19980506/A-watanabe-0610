var delete_button = document.getElementById();

var form = document.createElement('form');
var request = document.createElement('input');

function postForm(value) {

    var form = document.createElement('form');
    var request = document.createElement('input');

    form.method = 'POST';
    form.action = '/product/delete';

    request.type = 'hidden'; //入力フォームが表示されないように
    request.name = 'text';
    request.value = value;

    form.appendChild(request);
    document.body.appendChild(form);

    form.submit();

}