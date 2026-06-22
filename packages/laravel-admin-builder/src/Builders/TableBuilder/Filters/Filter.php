<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Filters;

use Closure;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class Filter
 *
 * Abstract base class for all table filters.
 *
 * Filters are responsible for:
 * - Rendering filter UI inputs
 * - Validating incoming filter values
 * - Applying conditions to the query builder
 *
 * Each filter defines the column it operates on and the
 * operator used to build the query condition.
 *
 * Example usage:
 *
 * TextFilter::make('name')
 *     ->label('User Name')
 *     ->operator('like');
 *
 * SelectFilter::make('status')
 *     ->defaultValue('active');
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Filters
 */
abstract class Filter
{
    /**
     * Unique filter identifier.
     *
     * @var string
     */
    protected string $name;

    /**
     * Display label shown in the UI.
     *
     * @var string
     */
    protected string $label;

    /**
     * Database column used for filtering.
     *
     * @var string
     */
    protected string $column;

    /**
     * SQL operator used when applying the filter.
     *
     * @var string
     */
    protected string $operator = '=';

    /**
     * Default value when the filter is not provided.
     *
     * @var mixed
     */
    protected $defaultValue = null;

    /**
     * Optional custom query modifier callback.
     *
     * Signature:
     * function($query, mixed $value): void
     *
     * @var Closure|null
     */
    protected ?Closure $queryModifier = null;

    /**
     * Optional help text displayed in the filter UI.
     *
     * @var string|null
     */
    protected ?string $helpText = null;

    /**
     * Validation rules for the filter value.
     *
     * Can be a string or array compatible with Laravel Validator.
     *
     * @var mixed
     */
    protected $rules = null;

    /**
     * Custom validation error messages.
     *
     * @var array
     */
    protected array $validationMessages = [];

    /**
     * Whether validation is enabled for this filter.
     *
     * @var bool
     */
    protected bool $validationEnabled = false;

    /**
     * Whether this filter should be hidden from the UI.
     *
     * Hidden filters can still be applied programmatically.
     *
     * @var bool
     */
    protected bool $hidden = false;

    /**
     * Create a new filter instance.
     */
    public static function make(string $name): static
    {
        $instance = new static();

        $instance->name = $name;
        $instance->column = $name;

        // Generate a readable label
        $instance->label = ucfirst(str_replace('_', ' ', $name));

        return $instance;
    }

    /** Set filter label */
    public function label(string $label): self
    {
        $this->label = $label;
        return $this;
    }

    /** Set database column used for filtering */
    public function column(string $column): self
    {
        $this->column = $column;
        return $this;
    }

    /** Set SQL operator */
    public function operator(string $operator): self
    {
        $this->operator = $operator;
        return $this;
    }

    /** Set default value */
    public function defaultValue($value): self
    {
        $this->defaultValue = $value;
        return $this;
    }

    /**
     * Define a custom query modifier.
     *
     * Allows full control over how the filter
     * modifies the underlying query.
     */
    public function query(callable $callback): self
    {
        $this->queryModifier = Closure::fromCallable($callback);
        return $this;
    }

    /**
     * Set validation rules for the filter value.
     */
    public function rules($rules): self
    {
        $this->rules = $rules;
        $this->validationEnabled = true;

        return $this;
    }

    /**
     * Define custom validation error messages.
     */
    public function validationMessages(array $messages): self
    {
        $this->validationMessages = $messages;
        return $this;
    }

    /** Set optional help text */
    public function help(string $text): self
    {
        $this->helpText = $text;
        return $this;
    }

    /** Hide the filter from UI */
    public function hidden(bool $hidden = true): self
    {
        $this->hidden = $hidden;
        return $this;
    }

    /** Get filter name */
    public function getName(): string { return $this->name; }

    /** Get filter label */
    public function getLabel(): string { return $this->label; }

    /** Get database column */
    public function getColumn(): string { return $this->column; }

    /** Get SQL operator */
    public function getOperator(): string { return $this->operator; }

    /** Get default value */
    public function getDefaultValue() { return $this->defaultValue; }

    /** Get help text */
    public function getHelpText(): ?string { return $this->helpText; }

    /** Determine if the filter is hidden */
    public function isHidden(): bool { return $this->hidden; }

    /**
     * Get filter type based on class name.
     */
    public function getType(): string
    {
        return class_basename($this);
    }

    /**
     * Validate the filter value using Laravel Validator.
     *
     * @throws ValidationException
     */
    public function validate($value): bool
    {
        if (!$this->validationEnabled || !$this->rules) {
            return true;
        }

        $validator = Validator::make(
            [$this->name => $value],
            [$this->name => $this->rules],
            $this->validationMessages
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return true;
    }

    /**
     * Apply the filter to the query.
     *
     * If a custom query modifier is defined it will be used,
     * otherwise a default condition will be applied.
     */
    public function apply($query, $value): void
    {
        // Skip empty values
        if ($value === null || $value === '') {
            return;
        }

        // Custom query handler
        if ($this->queryModifier) {
            call_user_func($this->queryModifier, $query, $value);
            return;
        }

        // Default condition
        $this->applyCondition($query, $value);
    }

    /**
     * Apply the default filter condition.
     */
    protected function applyCondition($query, $value): void
    {
        match ($this->operator) {
            'like' => $query->where($this->column, 'like', "%{$value}%"),
            'not like' => $query->where($this->column, 'not like', "%{$value}%"),
            'in' => $query->whereIn($this->column, (array) $value),
            'not in' => $query->whereNotIn($this->column, (array) $value),
            'between' => $query->whereBetween($this->column, $value),
            '>' => $query->where($this->column, '>', $value),
            '>=' => $query->where($this->column, '>=', $value),
            '<' => $query->where($this->column, '<', $value),
            '<=' => $query->where($this->column, '<=', $value),
            '!=' => $query->where($this->column, '!=', $value),
            default => $query->where($this->column, '=', $value),
        };
    }

    /**
     * Render the filter UI element.
     *
     * Implemented by concrete filter classes.
     */
    abstract public function render(string $tableId, mixed $currentValue = null): string;

    /**
     * Convert filter configuration to array.
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'label' => $this->label,
            'type' => $this->getType(),
            'operator' => $this->operator,
            'hidden' => $this->hidden,
        ];
    }
}
