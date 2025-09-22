<?php

namespace App\View\Components;

use Illuminate\View\Component;

class FloatingInput extends Component
{
    public $type;
    public $name;
    public $label;
    public $value;
    public $required;
    public $icon;
    public $placeholder;

    public function __construct(
        $name,
        $type = 'text',
        $placeholder = null,
        $value = '',
        $required = false,
        $icon = null
    ) {
        $this->type = $type;
        $this->name = $name;
        $this->label = $placeholder ?? ucwords(str_replace('_', ' ', $name));
        $this->placeholder = $placeholder;
        $this->value = $value;
        $this->required = $required;
        $this->icon = $icon;
    }

    public function render()
    {
        return view('components.floating-input');
    }
}