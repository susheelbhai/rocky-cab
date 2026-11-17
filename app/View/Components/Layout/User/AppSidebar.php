<?php

namespace App\View\Components\Layout\User;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppSidebar extends Component
{
    public function render(): View
    {
        return view('layouts.user.app-sidebar');
    }
}
