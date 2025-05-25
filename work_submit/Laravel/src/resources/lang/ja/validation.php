<?php

return [
    'required' => ':attribute は必須項目です。',
    'email' => ':attribute には有効なメールアドレスを指定してください。',
    'max' => [
        'string' => ':attribute は :max 文字以内で入力してください。',
    ],
    'min' => [
        'string' => ':attribute は :min 文字以上で入力してください。',
    ],
    'confirmed' => ':attribute（確認用）が一致しません。',
    'unique' => ':attribute は既に使用されています。',
    'numeric' => ':attribute は数字で入力してください。',
    'image' => ':attribute には画像ファイルを指定してください。',
    'attributes' => [
        'name' => '名前',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
    ],
];