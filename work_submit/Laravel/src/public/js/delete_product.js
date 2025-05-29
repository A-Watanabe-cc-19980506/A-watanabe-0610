function postForm(value) {
    
    confirm ('削除しますか?')

    var form = document.createElement('form');
    var request = document.createElement('input');

    form.method = 'POST';
    form.action = 'http://localhost:8081/product/delete';

    request.type = 'hidden'; //入力フォームが表示されないように
    request.name = 'text';
    request.value = value;

    form.appendChild(request);
    document.body.appendChild(form);

    form.submit();
    //alert('送信したで');
}