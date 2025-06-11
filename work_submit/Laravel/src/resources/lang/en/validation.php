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
    
    'attributes' => [
        'last_name_kana' => 'セイ',
        'first_name_kana' => 'メイ',
        'last_name_kanji' => '姓',
        'first_name_kanji' => '名',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'category_id' => 'カテゴリID',
        'name' => '商品名',
        'price' => '価格',
        'image_path' => '商品画像',
        'title' => 'タイトル',
        'text' => 'お知らせ',
        'start_at' => 'お知らせ開始日',
        'end_at' => 'お知らせ終了日',
    ],
    'messages' => [

    ],
    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
        'password.min' => 'パスワードは7~50文字で入力してください。',
        'password.max' => 'パスワードは7~50文字で入力してください。',
        'price.max' => '価格は1桁から9桁の間で指定してください。',
        'price.min' => '価格は1桁から9桁の間で指定してください。',
    ],

];
