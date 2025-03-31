<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CategoryProductListItem extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        public int $id,
        public string $name,
        public int $price,
        public string $imagePath,
    ) {}

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.category-product-list-item');
    }
}
