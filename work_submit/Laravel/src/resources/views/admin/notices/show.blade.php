@extends('layouts.add_template')
@section('title', 'お知らせ詳細')
@section('css', asset('css/notice_detail.css'))
@section('method', "POST")
@section('action', route('admin.notices.update', $notification->id))
@section('code')
    @method('PUT')
    <label class="input_label" for="title">タイトル</label>
    <input type="text" class="text_input_w100" name="title" value="{{ $notification->title }}" required="" maxlength="255">
    @error('title')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <label class="input_label" for="text">お知らせ内容</label>
    <br>
    <textarea class="notification_textarea" name="text" required="" maxlength="255">{{$notification->text}}</textarea>
    @error('text')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <input type="hidden" name="id" value="{{$notification->id}}">
    <br>
    <label class="input_label" for="start_at">開始日</label>
    <input type="date" class="text_input_w100" name="start_at" value="{{$notification->start_at}}">
    @error('start_at')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <label class="input_label" for="start_at">終了日</label>
    <input type="date" class="text_input_w100" name="end_at" value="{{$notification->end_at}}">
    @error('end_at')
        <li class="error_msg">{{ $message }}</li>
    @enderror
    <br>
    <input class="submit_btn" type="submit" value="更新">
@endsection
@section('href', Route('admin.notices.index'))