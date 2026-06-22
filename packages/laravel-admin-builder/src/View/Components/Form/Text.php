<?php

namespace NovinTech\AdminBuilder\View\Components\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Text extends Component
{
    public $sectionClass;
    public $label;
    public $id;
    public $name;
    public $type;
    public $prefix;
    public $suffix;
    public $role;
    public $required;
    public $class;
    public $value;
    public $hint;
    /**
     * Create a new component instance.
     */
    public function __construct(
        $sectionClass = "col-md-12",
        $label = null,
        $id = null,
        $name = null,
        $type = "text",
        $prefix = null,
        $suffix = null,
        $required = false,
        $class = null,
        $value = null,
        $hint = null
    ) {
        $this->sectionClass = $sectionClass;
        $this->label = $label;
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->prefix = $prefix;
        $this->suffix = $suffix;
        $this->required = $required;
        $this->class = $class;
        $this->value = $value;
        $this->hint = $hint;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('core::components.form.text');
    }
}
