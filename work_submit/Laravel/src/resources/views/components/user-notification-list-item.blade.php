{{-- ユーザー画面用お知らせ一覧テンプレート --}}
@php
use Illuminate\Support\Carbon;
@endphp

<div>
    <p>{{ Carbon::parse($postDay)->format("Y/m/d"); }}&nbsp;&nbsp;<a href="/notification/detail/{{ $id }}">{{ $title }}</a></p>
</div>
