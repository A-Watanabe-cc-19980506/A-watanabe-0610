<?php
function validation($data) {
    $errors = [];

    if (empty($_POST['user'])) {
        $errors['user'] = 'お名前は必須です。';
        return $errors;
    } elseif (mb_strlen($data['user']) > 30) {
        $errors['user'] = 'お名前は30文字以内で入力してください。';
    }
    if (empty($data['age'])) {
        $errors['age'] = 'ご年齢は必須です。';
    }
    if (empty($data['gender'])) {
        $errors['gender'] = '性別は必須です。';
    }
    if (empty($data['contact'])) {
        $errors['contact'] = 'お問い合わせ内容は必須です。';
    } elseif (mb_strlen($data['contact']) > 1000) {
        $errors['contact'] = 'お問い合わせ内容は1000文字以内で入力してください。';
    }
    return $errors;
}

?>