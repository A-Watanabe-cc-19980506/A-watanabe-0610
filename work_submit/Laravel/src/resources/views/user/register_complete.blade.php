@extends('layouts.app')

@section('content')
<div class="container">
  <h2>会員登録が完了しました</h2>

  <p>ご登録ありがとうございます。ログイン画面からログインしてください。</p>

  <a href="{{ route('login') }}" class="btn btn-primary">ログイン画面へ</a>
</div>
@endsection

