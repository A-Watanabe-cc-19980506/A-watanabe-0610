@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('/css/admin_registration.css') }}?v={{ time() }}">
@endsection

@section('content')
<div id="container">
    <form method="POST" action="{{ route('admin.notification.store') }}">
        @csrf

        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" value="{{ old('title') }}" required maxlength="255">
        @error('title')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea class="text_input_w100" name="text" required maxlength="255">{{ old('text') }}</textarea>
        @error('text')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="start_at">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_at" value="{{ old('start_at') }}" required>
        @error('start_at')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="end_at">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_at" value="{{ old('end_at') }}" required>
        @error('end_at')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <input class="submit_btn" type="submit" value="登録">
    </form>

    <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
    </div>
</div>
@endsection