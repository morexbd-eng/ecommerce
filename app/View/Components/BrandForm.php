<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BrandForm extends Component
{
    public $brand;
    public $isEdit;

    /**     
    * Create a new component instance.
     */
    public function __construct($brand = null)
    {
        $this->brand = $brand;
        $this->isEdit = $brand !== null;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.brand-form');
    }
}
