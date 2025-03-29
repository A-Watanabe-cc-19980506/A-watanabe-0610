@php
use Illuminate\Support\Facades\Date;
@endphp

<div>
    <!-- Waste no more time arguing what a good man should be, be one. - Marcus Aurelius -->
    <tr>
        <td>{{ $id }}</td>
        <td>{{ $title }}</td>
        <td>{{ Date::parse($startAt)->format("Y/m/d"); }}</td>
        <td>{{ Date::parse($endAt)->format("Y/m/d"); }}</td>
        {{-- <td>{{ $startAt }}</td>  これうまくいった--}}
        {{-- <td>{{ $endAt }}</td> これうまくいった--}}
        <td><a href="/admin/notification/detail/{{ $id }}">詳細</a></td>
        <td><a href="/admin/notification/delete/{{ $id }}"
          onclick="return confirm('削除しますか?')">削除</a></td>
      </tr>
</div>
