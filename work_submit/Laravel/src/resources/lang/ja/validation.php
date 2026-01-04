<?php

return [
    'required' => ':attributeは必ず入力してください。',
    'max' => [
    'string' => ':attributeは:max文字以内で入力してください。',
    ],
    'unique' => 'この:attributeはすでに使用されています。',
    'email' => 'ご入力いただいた:attributeは正しいメールアドレス形式ではありません。',
    'custom' => [
        'password' => [
            'min' => 'パスワードは7~50文字で入力してください。',
            'max' => 'パスワードは7~50文字で入力してください。',
        ],
    ],
    

    'attributes' => [
        'last_name_kana' => 'セイ',
        'first_name_kana' => 'メイ',
        'last_name_kanji' => '姓',
        'first_name_kanji' => '名',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
    ],
];
