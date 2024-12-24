@extends('layouts.registrationapp')

@section('head_title', '登録情報確認')

@section('body_title', '以下の内容で登録します。お間違いないですか？')

@section('action', route('registration.completed'))

@section('readonly', 'readonly')

@section('password')
    <div style="display: none">
        <input class="text_input_w100" id="password" type="password" name="password" value="{{ old('password') }}" minlength="7"
            maxlength="50" required readonly>
    </div>
@endsection

@section('back_btn')
    <div class="back_btn">
        <a href="{{ 'index' }}">戻る</a>
    </div>
@endsection
