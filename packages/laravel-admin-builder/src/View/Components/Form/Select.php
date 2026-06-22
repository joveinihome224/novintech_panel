<?php

namespace NovinTech\AdminBuilder\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Select extends Component
{
    public $sectionClass;
    public $label;
    public $id;
    public $name;
    public $required;
    public $multiple;
    public $class;
    public $items;
    public $selectedItem;
    public $hint;
    public $allowClear;
    public $allowSearch;
    /**
     * Create a new component instance.
     */
    public function __construct(
        $sectionClass = "col-md-12",
        $label = null,
        $id = null,
        $name = null,
        $required = false,
        $multiple = false,
        $class = null,
        $items = null,
        $selectedItem = null,
        $hint = null,
        $allowClear = false,
        $allowSearch = false
    ) {
        $this->sectionClass = $sectionClass;
        $this->label = $label;
        $this->id = $id;
        $this->name = $name;
        $this->required = $required;
        $this->multiple = $multiple;
        $this->class = $class;
        $this->items = $items;
        $this->selectedItem = $selectedItem;
        $this->hint = $hint;
        $this->allowClear = $allowClear;
        $this->allowSearch = $allowSearch;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('core::components.form.select');
    }
}
