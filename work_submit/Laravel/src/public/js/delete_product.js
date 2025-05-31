
function postForm(id) {
    const ret = confirm("削除しますか？");
    if(ret) {
        var form = document.createElement('form');
        var request = document.createElement('input');

        form.method = 'POST';
        form.action = 'http://localhost:8081/product/delete/0';

        request.type = 'hidden'; //入力フォームが表示されないように
        request.name = 'text';
        request.id = id;

        form.appendChild(request);
        document.body.appendChild(form);

        form.submit();
    }
}