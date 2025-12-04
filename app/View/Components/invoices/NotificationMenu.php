<?php

namespace App\View\Components\invoices;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class NotificationMenu extends Component
{
    public $notifications;
    public $newCount;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($count = 10)
    {
        $user = auth()->user();
        $this->notifications = $user->unreadNotifications()->take($count)->get();
        $this->newCount = $user->notifications()->count();
    
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.invoices.notification-menu');
    }
}
