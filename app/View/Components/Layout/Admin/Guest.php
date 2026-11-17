<?php

namespace App\View\Components\Layout\Admin;

use Illuminate\View\Component;
use Illuminate\View\View;

class Guest extends Component
{
    public function __construct(
        public string $title = '',
        public ?string $description = null,
    ) {}

    public function render(): View
    {
        return view('layouts.admin.guest');
    }
}
