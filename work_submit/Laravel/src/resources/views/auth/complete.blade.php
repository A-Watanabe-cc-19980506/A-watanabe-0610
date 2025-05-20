@extends('layouts.app')
@section('title' , '登録完了')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/register.css') }}">
@endsection

@section('content')
    <div class="contents">
        <p class="form_title">ユーザー登録が完了しました。</p>
        <a class="btn" href="{{ route('home') }}">トップへ戻る</a>
        <a class="btn-back" href="{{ route('login') }}">ログイン</a>
    </div>
@endsection

