<?php

return [
    // 代表的なバリデーションメッセージ
    'required' => ':attributeは必須です。',
    'email'    => '有効なメールアドレスを入力してください。',
    'unique'   => 'この:attributeは既に登録されています。',
    'max' => [
        'string' => ':attributeは:max文字以内で入力してください。',
    ],
    'min' => [
        'string' => ':attributeは:min文字以上で入力してください。',
    ],
    'regex' => ':attributeの形式が正しくありません。',
    
    // :attribute の置き換え（日本語の項目名）
    'attributes' => [
        'last_name_kana'   => 'セイ',
        'first_name_kana'  => 'メイ',
        'last_name_kanji'  => '姓（漢字）',
        'first_name_kanji' => '名（漢字）',
        'email'            => 'メールアドレス',
        'password'         => 'パスワード',
    ],

    // 必要に応じた個別メッセージ（FormRequestのmessages()より優先されません）
    'custom' => [
        'last_name_kana' => [
            'regex' => 'セイは全角カタカナで入力してください。',
        ],
        'first_name_kana' => [
            'regex' => 'メイは全角カタカナで入力してください。',
        ],
    ],
];