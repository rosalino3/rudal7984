<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class CountdownTimer extends Component
{
    public array $draws;

    /**
     * Constructor - Menerima array draws dari controller
     */
    public function __construct(array $draws)
    {
        $this->draws = $draws;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.countdown-timer');
    }
}