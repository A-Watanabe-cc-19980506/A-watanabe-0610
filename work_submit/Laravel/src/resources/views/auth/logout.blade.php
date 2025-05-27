@extends('layouts.app')
@section('title' , 'ログイン')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/login.css') }}">
@endsection

@section('content')
    <div class="contents">
        <p class="form__title"><b>ログアウト</b></p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <input class="btn" type="submit" value="ログアウト">
        </form>
    </div>
@endsection