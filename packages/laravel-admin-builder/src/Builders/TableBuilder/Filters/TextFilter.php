<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Filters;

/**
 * Class TextFilter
 *
 * Simple text-based input filter.
 *
 * This filter renders a standard HTML input element and applies
 * filtering using the operator defined on the base Filter class.
 *
 * Common use cases:
 * - Text search
 * - Email filtering
 * - Numeric filtering
 * - Date filtering
 *
 * Example:
 *
 * TextFilter::make('name')
 *     ->label('Name')
 *     ->placeholder('Search by name...')
 *     ->operator('like');
 *
 * TextFilter::make('email')
 *     ->label('Email Address')
 *     ->inputType('email');
 *
 * TextFilter::make('created_at')
 *     ->label('Created Date')
 *     ->inputType('date')
 *     ->operator('>=');
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Filters
 */
class TextFilter extends Filter
{
    /**
     * Input placeholder text.
     *
     * @var string
     */
    protected string $placeholder = 'Search...';

    /**
     * HTML input type.
     *
     * Examples:
     * - text
     * - search
     * - email
     * - number
     * - date
     * - datetime-local
     *
     * @var string
     */
    protected string $inputType = 'text';

    /**
     * Set the input placeholder text.
     */
    public function placeholder(string $placeholder): self
    {
        $this->placeholder = $placeholder;

        return $this;
    }

    /**
     * Set the HTML input type.
     *
     * Example:
     *
     * TextFilter::make('email')->inputType('email');
     */
    public function inputType(string $type): self
    {
        $this->inputType = $type;

        return $this;
    }

    /**
     * Get the input placeholder.
     */
    public function getPlaceholder(): string
    {
        return $this->placeholder;
    }

    /**
     * Get the configured input type.
     */
    public function getInputType(): string
    {
        return $this->inputType;
    }

    /**
     * Render the text filter UI.
     */
    public function render(string $tableId, mixed $currentValue = null): string
    {
        $value = $currentValue ?? $this->defaultValue;

        $name = "filter_{$tableId}_{$this->name}";

        $helpHtml = $this->helpText
            ? '<p class="filter-help">' . e($this->helpText) . '</p>'
            : '';

        return <<<HTML
        <div class="filter-item">
            <label class="filter-label">{$this->escapedLabel()}</label>
            <input type="{$this->escapedInputType()}"
                   name="{$this->escaped($name)}"
                   value="{$this->escaped($value)}"
                   placeholder="{$this->escapedPlaceholder()}"
                   class="filter-input">
            {$helpHtml}
        </div>
        HTML;
    }

    /**
     * Escape arbitrary output for safe HTML rendering.
     */
    protected function escaped(mixed $value): string
    {
        return e((string) $value);
    }

    /**
     * Escape the filter label.
     */
    protected function escapedLabel(): string
    {
        return $this->escaped($this->label);
    }

    /**
     * Escape the placeholder value.
     */
    protected function escapedPlaceholder(): string
    {
        return $this->escaped($this->placeholder);
    }

    /**
     * Escape the input type.
     */
    protected function escapedInputType(): string
    {
        return $this->escaped($this->inputType);
    }
}
