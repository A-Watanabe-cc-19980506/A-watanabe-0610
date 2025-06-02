@extends('layouts.add_template')
@section('title', 'お知らせ追加')
@section('css', asset('css/notice_add.css'))
@section('method', "post")
@section('action', route('admin.notice_add_table'))
@section('code')
    <label class="input_label" for="title">タイトル</label>
    <br>
    <input class="text_input_w100" type="text" name="title" required="" maxlength="255">
    @error('title')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <label class="input_label" for="text">お知らせ内容</label>
    <br>
    <textarea style="height: 11.2%" class="text_input_w100" name="text" required="" maxlength="255"></textarea>
    @error('text')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <label class="input_label" for="start_at">お知らせ開始日</label>
    <br>
    <input class="text_input_w100" type="date" name="start_at" required="">
    @error('start_at')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <label class="input_label" for="end_at">お知らせ終了日</label>
    <br>
    <input class="text_input_w100" type="date" name="end_at" required="">
    @error('end_at')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <input class="submit_btn" type="submit" value="登録">
@endsection
@section('href', Route('admin.index'))