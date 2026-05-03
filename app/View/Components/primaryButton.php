<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class primaryButton extends Component
{
    public $type;
    public $block;

    /**
     * Create a new component instance.
     */
    public function __construct($type = 'button', $block = false)
    {
        $this->type = $type;
        $this->block = $block;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.primary-button');
    }
}
