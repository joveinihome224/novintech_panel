<?php

namespace NovinTech\AdminBuilder\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ErrorValidation extends Component
{
    public $name;
    /**
     * Create a new component instance.
     */
    public function __construct(
        $name = null,
    ) {
        $this->name = $name;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('core::components.form.error-validation');
    }
}
