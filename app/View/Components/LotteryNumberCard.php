<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class LotteryNumberCard extends Component
{
    public string $label;
    public string $value;
    public string $size;
    public string $color;

    /**
     * Constructor - Menerima data dari parent view
     */
    public function __construct(
        string $label,
        string $value,
        string $size = 'lg',
        string $color = 'gold'
    ) {
        $this->label = $label;
        $this->value = $value;
        $this->size = $size;
        $this->color = $color;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.lottery-number-card');
    }

    /**
     * Get text size class berdasarkan size
     */
    public function getTextSizeClass(): string
    {
        return match($this->size) {
            'sm' => 'text-sm',
            'md' => 'text-lg',
            'lg' => 'text-xl',
            'xl' => 'text-2xl',
            default => 'text-xl',
        };
    }

    /**
     * Get text color class berdasarkan color
     */
    public function getTextColorClass(): string
    {
        return match($this->color) {
            'red' => 'text-red-500',
            'yellow' => 'text-yellow-400',
            'green' => 'text-green-500',
            'gold' => 'text-[#d4af37]',
            'gray' => 'text-gray-400',
            default => 'text-[#d4af37]',
        };
    }
}