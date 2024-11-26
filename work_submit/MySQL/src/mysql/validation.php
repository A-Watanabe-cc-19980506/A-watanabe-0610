<?php
  function validation($data) {
    
    $errors = [];

    if (is_null($_POST['user'])) {
      $errors['user'] = 'お名前は必須です。';
    } elseif (mb_strlen($data['user']) > 30) {
    $errors['user'] = 'お名前は30文字以内で入力してください。';
    }
    if (is_null($_POST['age'])) {
      $errors['age'] = 'ご年齢は必須です。';
    }
    if (is_null($_POST['gender'])) {
      $errors['gender'] = '性別は必須です。';
    }
    if (empty($data['contact'])) {
      $errors['contact'] = 'お問い合わせ内容は必須です。';
    } elseif (mb_strlen($data['contact']) > 1000) {
      $errors['contact'] = 'お問い合わせ内容は1000文字以内で入力してください。';
    }
    if (mb_strlen($data['request']) > 1000) {
      $errors['request'] = 'ご要望は1000文字以内で入力してください。';
    }
    return $errors;
  }

?>