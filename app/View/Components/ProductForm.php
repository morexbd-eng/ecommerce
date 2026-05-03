<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductForm extends Component
{
    public $categories;
    public $subcategories;
    public $brands;
    public $product;
    public $isEdit = false;

    /**
     * Create a new component instance.
     */
    public function __construct($categories = [], $subcategories = [], $brands = [], $product = null)
    {
        // collection convert (important)
        $this->categories = collect($categories);
        $this->subcategories = collect($subcategories);
        $this->brands = collect($brands);

        $this->product = $product;
        $this->isEdit = !is_null($product);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.product-form');
    }
}