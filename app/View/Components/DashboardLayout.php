<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class DashboardLayout extends Component
{
    /**
     * Optional page identifier for JS (e.g. 'kitchen' for live orders).
     */
    public function __construct(
        public string $page = ''
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('layouts.dashboard');
    }
}
