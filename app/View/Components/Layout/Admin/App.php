<?php

namespace App\View\Components\Layout\Admin;

use Illuminate\View\Component;
use Illuminate\View\View;

class App extends Component
{
    public function render(): View
    {
        return view('layouts.admin.app');
    }
}
