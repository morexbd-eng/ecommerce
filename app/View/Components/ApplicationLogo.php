<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ApplicationLogo extends Component
{
    public $width;
    public $height;
    public $src;
    public $url;

    /**
     * Create a new component instance.
     */
    public function __construct($width = null, $height = null, $src = null, $url = null)
    {
        $this->width = $width;
        $this->height = $height;
        $this->src = $src;
        $this->url = $url;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.application-logo');
    }
}
