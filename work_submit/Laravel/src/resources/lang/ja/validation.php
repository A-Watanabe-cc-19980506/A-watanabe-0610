<?php

return [

    'required' => ':attributeは必ず入力してください。',
    'email' => 'ご入力いただいた:attributeは正しい:attribute形式ではありません。',
    'max' => ':attributeは:max文字以内で入力してください。',
    'unique' => 'このメールアドレスはすでに使用されています。',
    'regex' => '全角カタカナで入力してください。',
    'exists' => '存在しないカテゴリです。',
    'date' => ':attributeは日付形式で入力してください。',
    'after_or_equal' => 'お知らせ終了日はお知らせ開始日以降の日付を指定してください。',
    'integer' => ':attributeは1桁から9桁の間で指定してください。',

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
        'password.min' => 'パスワードは7~50文字で入力してください。',
        'password.max' => 'パスワードは7~50文字で入力してください。',
        'price.min' => '価格は1桁から9桁の間で指定してください。',
        'price.max' => '価格は1桁から9桁の間で指定してください。',
    ],

];
