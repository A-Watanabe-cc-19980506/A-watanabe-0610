@extends('layouts.app')
@section('title' , '登録情報確認')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
    <div class="contents">
        <p class="form_title"><b>以下の内容で登録します。お間違いないですか？</b></p>

        <div class="input_row">
            <div class="input_item">
                <div class="div_w_95">
                    <label class="form_label"><b>セイ</b></label>
                    <input type="text" class="form_control" value="{{ $data['last_name_kanji'] }}" readonly>
                </div>
            </div>
            <div class="div_w_5"></div>
            <div class="input_item">
                <div class="div_w_95">
                    <label class="form_label"><b>メイ</b></label>
                    <input type="text" class="form_control" value="{{ $data['first_name_kana'] }}" readonly>
                </div>
            </div>
        </div>
                
        <div class="input_row">
            <div class="input_item">
                <div class="div_w_95">
                    <label class="form_label"><b>姓</b></label>
                    <input type="text" class="form_control" value="{{ $data['last_name_kanji'] }}" readonly>
                </div>
            </div>
            <div class="div_w_5"></div>
            <div class="input_item">
                <div class="div_w_95">
                    <label class="form_label"><b>名</b></label>
                    <input type="text" class="form_control" value="{{ $data['first_name_kanji'] }}" readonly>
                </div>
            </div>
        </div>

        <!-- アドレス入力 -->
        <label class="form_label"><b>メールアドレス</b></label>
        <input type="text" class="form_input_text" value="{{ $data['email'] }}" readonly>

        <!-- 登録ボタン -->
        <form method="POST" action="{{ route('register.complete') }}">
            @csrf
            <input class="btn" type="submit" value="登録">
        </form>

        <!-- 戻るボタン -->
        <form method="POST" action="{{ route('register.form') }}">
            @csrf
            <input type="hidden" name="back" value="1">
            @foreach ($data as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <input type="hidden" name="role" value="user">
            <button type="submit" class="btn-back">戻る</button>
        </form>
    </div>
@endsection

