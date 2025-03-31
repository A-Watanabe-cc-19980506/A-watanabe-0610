{{-- 管理者用お知らせ一覧テンプレート --}}
@php
use Illuminate\Support\Carbon;
@endphp

<div>
    <!-- Waste no more time arguing what a good man should be, be one. - Marcus Aurelius -->
    <tr>
        <td>{{ $id }}</td>
        <td>{{ Str::limit($title, 21, '...') }}</td>
        <td>{{ Carbon::parse($startAt)->format("Y/m/d"); }}</td>
        <td>{{ Carbon::parse($endAt)->format("Y/m/d"); }}</td>
        <td><a href="/admin/notification/detail/{{ $id }}">詳細</a></td>
        <td><a href="/admin/notification/delete/{{ $id }}" onclick="return confirm('削除しますか?')">削除</a></td>
    </tr>
</div>
