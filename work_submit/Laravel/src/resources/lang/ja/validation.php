<?php

return [
    'required' => ':attributeは必ず入力してください。',
    'email' => ':attributeの形式が正しくありません。',
    'max' => [
        'string' => ':attributeは:max文字以内で入力してください。',
    ],
    'after_or_equal' => ':attributeには開始日以降の日付を入力してください。',
    'attributes' => [
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'title' => 'タイトル',
        'text' => 'お知らせ内容',
        'start_at' => 'お知らせ開始日',
        'end_at' => 'お知らせ終了日',
    ],
];
