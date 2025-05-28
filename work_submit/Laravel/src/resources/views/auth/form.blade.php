@extends('layouts.app')
@section('title' , '新規会員登録')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
    <div class="contents">
        <p class="form_title"><b>会員登録</b></p>
        <form method="POST" action="{{ route('register.confirm') }}">
            @csrf
            <!-- 名前入力 -->
            <div class="input_row">
                <div class="input_item">
                    <div class="div_w_95">
                        <label class="form_label" for="last_name_kana"><b>セイ</b></label>
                        <input id="last_name_kana" class="form_control @error('last_name_kana') is-invalid @enderror" name="last_name_kana" type="text" value="{{ old('last_name_kana') }}" maxlength="30" required>
                        @error('last_name_kana')
                            <p class="error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="div_w_5"></div>
                <div class="input_item">
                    <div class="div_w_95">
                        <label class="form_label" for="first_name_kana"><b>メイ</b></label>
                        <input id="first_name_kana" class="form_control" name="first_name_kana" type="text" value="{{ old('first_name_kana') }}" maxlength="30" required>
                        @error('first_name_kana')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
                
            <div class="input_row">
                <div class="input_item">
                    <div class="div_w_95">
                        <label class="form_label" for="last_name_kanji"><b>姓</b></label>
                        <input id="last_name_kanji" class="form_control" name="last_name_kanji" type="text" value="{{ old('last_name_kanji') }}" maxlength="30" required>
                        @error('last_name_kanji')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="div_w_5"></div>
                <div class="input_item">
                    <div class="div_w_95">
                        <label class="form_label" for="first_name_kanji"><b>名</b></label>
                        <input id="first_name_kanji" class="form_control" name="first_name_kanji" type="text" value="{{ old('first_name_kanji') }}" maxlength="30" required>
                        @error('first_name_kanji')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- アドレス入力 -->
            <label class="form_label" for="email"><b>メールアドレス</b></label>
            <input id="email" class="form_input_text" name="email" type="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <!-- パスワード入力 -->
            <label class="form_label" for="password"><b>パスワード</b></label>
            <input id="password" class="form_input_text" name="password" type="password" maxlength="50" minlength="7" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <input type="submit" class="btn" value="送信">
        </form>
    </div>
@endsection
