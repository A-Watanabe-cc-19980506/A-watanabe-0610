<?php

namespace App\View\Components;

use Illuminate\Support\Facades\Date;
use Illuminate\View\Component;

class NotificationListItem extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        public int $id,
        public string $title,
        // public string $text,
        public string $startAt, //dateだが、表示としてはstring
        // public Date $startAt, 
        public string $endAt, //dateだが、表示としてはstring
        // public Date $endAt, 
    ) {}

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.notification-list-item');
    }
}
