<?php

namespace App\View\Components;

use App\Models\LotteryResult;
use Illuminate\View\Component;
use Illuminate\View\View;

class LotteryCard extends Component
{
    public LotteryResult $result;

    /**
     * Constructor - Menerima model LotteryResult
     */
    public function __construct(LotteryResult $result)
    {
        $this->result = $result;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.lottery-card');
    }
}