<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserNotificationListItem extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        public string $postDay,
        public string $title,
        public string $id,
    ) {}

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.user-notification-list-item');
    }
}
