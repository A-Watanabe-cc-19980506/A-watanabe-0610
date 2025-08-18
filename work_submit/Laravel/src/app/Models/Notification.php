<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'text',
        'start_at',
        'end_at',
    ];

    // 削除処理
    public function deleteNotificationById($id)
    {
        return $this->destroy($id);
    }

    // 更新処理
    public function updatenotifications($request, $notifications)
    {
        $result = $notifications->fill([
            'title' => $request->title,
            'text' => $request->text,
            'start_at' => $request->start_at,
            'end_at' => $request->end_at
        ])->save();

        return $result;
    }
}
