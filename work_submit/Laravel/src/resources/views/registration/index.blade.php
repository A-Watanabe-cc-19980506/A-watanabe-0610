@extends('layouts.registrationapp')

@section('head_title','新規会員登録')

@section('body_title','会員登録')

@section('action',route('registration.confirm'))

@section('password')
    <label class="input_label" for="password">パスワード</label>
    <div></div>
    <input class="text_input_w100" id="password" type="password" name="password" minlength="7" maxlength="50" required>
    @error ('password')
                <div>
                    <li class="error_msg">{{ $errors->first('password') }}</li>
                </div>
    @enderror
    <div></div>
@endsection
    
