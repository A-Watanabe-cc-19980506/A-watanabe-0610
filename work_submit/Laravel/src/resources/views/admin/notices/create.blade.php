@extends('layouts.add_template')
@section('title', 'お知らせ追加')
@section('css', asset('css/notice_add.css'))
@section('method', "post")
@section('action', route('admin.notices.store'))
@section('code')
    <label class="input_label" for="title">タイトル</label>
    <br>
    <input class="text_input_w100" type="text" name="title" required="" maxlength="255" value="{{ old('title')}}">
    @error('title')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <label class="input_label" for="text">お知らせ内容</label>
    <br>
    <textarea style="height: 11.2%" class="text_input_w100" name="text" required="" maxlength="255">{{ old('text')}}</textarea>
    @error('text')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <label class="input_label" for="start_at">お知らせ開始日</label>
    <br>
    <input class="text_input_w100" type="date" name="start_at" required="" value="{{ old('start_at')}}">
    @error('start_at')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <label class="input_label" for="end_at">お知らせ終了日</label>
    <br>
    <input class="text_input_w100" type="date" name="end_at" required="" value="{{ old('end_at')}}">
    @error('end_at')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <input class="submit_btn" type="submit" value="登録">
@endsection
@section('href', Route('admin.index'))