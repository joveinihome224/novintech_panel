<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Columns;

use Closure;

/**
 * Class Column
 *
 * Abstract base class representing a table column.
 *
 * This class provides the core functionality shared by all
 * column types such as:
 *
 * - Label configuration
 * - Sorting & searching flags
 * - Relationship handling
 * - Value formatting
 * - Styling attributes
 * - Visibility controls
 *
 * Concrete column types (TextColumn, BadgeColumn, ImageColumn, etc.)
 * should extend this class and implement the `render()` method.
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Columns
 */
abstract class Column
{
    /**
     * Column data key.
     *
     * Used to retrieve the value from the row.
     *
     * @var string
     */
    protected string $name;

    /**
     * Column display label.
     *
     * @var string
     */
    protected string $label;

    /**
     * Whether the column can be sorted.
     *
     * @var bool
     */
    protected bool $sortable = false;

    /**
     * Whether the column can be searched.
     *
     * @var bool
     */
    protected bool $searchable = false;

    /**
     * Optional relationship name for relational data.
     *
     * @var string|null
     */
    protected ?string $relation = null;

    /**
     * Optional formatter callback.
     *
     * Signature:
     * function ($value, $row): mixed
     *
     * @var Closure|null
     */
    protected ?Closure $format = null;

    /**
     * HTML attributes applied to the column cell.
     *
     * @var array<string, mixed>
     */
    protected array $attributes = [];

    /**
     * Determines if the column should be hidden.
     *
     * @var bool
     */
    protected bool $hidden = false;

    /**
     * Optional column width.
     *
     * @var string|null
     */
    protected ?string $width = null;

    /**
     * Text alignment for the column.
     *
     * @var string
     */
    protected string $align = 'left';

    /**
     * Whether text wrapping is allowed.
     *
     * @var bool
     */
    protected bool $wrap = true;

    /**
     * Optional tooltip text for the column.
     *
     * @var string|null
     */
    protected ?string $tooltip = null;

    /**
     * Current row reference (if needed by implementations).
     *
     * @var mixed
     */
    protected $row;

    /**
     * Whether the column output should be escaped (default: true).
     *
     * @var bool
     */
    protected bool $escape = true;

    /**
     * Create a new column instance.
     *
     * The label is automatically generated from the column name.
     */
    public static function make(string $name): static
    {
        $instance = new static();
        $instance->name = $name;
        $instance->label = ucfirst(str_replace('_', ' ', $name));

        return $instance;
    }

    /** Set the column label */
    public function label(string $label): self
    {
        $this->label = $label;
        return $this;
    }

    /** Enable or disable sorting */
    public function sortable(bool $condition = true): self
    {
        $this->sortable = $condition;
        return $this;
    }

    /** Enable or disable searching */
    public function searchable(bool $condition = true): self
    {
        $this->searchable = $condition;
        return $this;
    }

    /**
     * Define a relationship for retrieving column data.
     *
     * Example:
     * ->relation('user', 'name')
     */
    public function relation(string $relation, ?string $column = null): self
    {
        $this->relation = $relation;

        if ($column) {
            $this->name = $column;
        }

        return $this;
    }

    /**
     * Apply a formatter callback to the column value.
     *
     * Example:
     * ->format(fn($value) => strtoupper($value))
     */
    public function format(callable $callback): self
    {
        $this->format = Closure::fromCallable($callback);
        return $this;
    }

    /**
     * Set a custom formatter that allows raw HTML output.
     * This is a shortcut for `raw()` + `format()`.
     *
     * @param callable $callback
     * @return $this
     */
    public function htmlFormat(callable $callback): self
    {
        $this->raw(true);
        $this->format($callback);
        return $this;
    }

    /**
     * Mark this column as raw HTML (disable automatic escaping).
     *
     * By default, all column values are escaped using `e()` to prevent XSS attacks.
     * Calling this method will allow raw HTML to be rendered in the column.
     * Use this method only when you trust the data source.
     *
     * @param bool $raw If true, disables escaping; if false, enables escaping.
     * @return $this
     *
     * @example
     * // Display a mobile number as a clickable link
     * TextColumn::make('mobile')
     *     ->raw()
     *     ->format(fn($v) => "<a href='tel:{$v}'>{$v}</a>");
     */
    public function raw(bool $raw = true): self
    {
        $this->escape = !$raw;
        return $this;
    }

    /**
     * Check if the column output should be escaped.
     *
     * @return bool True if escaping is enabled, false otherwise.
     */
    public function shouldEscape(): bool
    {
        return $this->escape;
    }


    /**
     * Add HTML attributes to the column cell.
     */
    public function attributes(array $attributes): self
    {
        $this->attributes = array_merge($this->attributes, $attributes);
        return $this;
    }

    /**
     * Set text alignment for the column.
     */
    public function align(string $align): self
    {
        $this->align = $align;

        return $this->attributes([
            'class' => "text-{$align}"
        ]);
    }

    /**
     * Set the column width.
     */
    public function width(string $width): self
    {
        $this->width = $width;

        return $this->attributes([
            'style' => "width: {$width};"
        ]);
    }

    /**
     * Hide the column.
     */
    public function hidden(bool $hidden = true): self
    {
        $this->hidden = $hidden;
        return $this;
    }

    /**
     * Prevent text wrapping in the column.
     */
    public function nowrap(): self
    {
        $this->wrap = false;

        return $this->attributes([
            'class' => 'whitespace-nowrap'
        ]);
    }

    /**
     * Add a tooltip to the column.
     */
    public function tooltip(string $tooltip): self
    {
        $this->tooltip = $tooltip;
        return $this;
    }

    /**
     * Merge this column with another column.
     *
     * Useful for combining multiple fields
     * such as first_name + last_name.
     */
    public function mergeWith(string $columnName, string $separator = ' '): MergedColumn
    {
        return MergedColumn::create($this, $columnName, $separator);
    }

    /** Get column name */
    public function getName(): string
    {
        return $this->name;
    }

    /** Get column label */
    public function getLabel(): string
    {
        return $this->label;
    }

    /** Determine if sorting is enabled */
    public function isSortable(): bool
    {
        return $this->sortable;
    }

    /** Determine if searching is enabled */
    public function isSearchable(): bool
    {
        return $this->searchable;
    }

    /** Determine if column is hidden */
    public function isHidden(): bool
    {
        return $this->hidden;
    }

    /** Get column width */
    public function getWidth(): ?string
    {
        return $this->width;
    }

    /** Get alignment */
    public function getAlign(): string
    {
        return $this->align;
    }

    /** Get tooltip */
    public function getTooltip(): ?string
    {
        return $this->tooltip;
    }

    /**
     * Retrieve the raw column value from the row.
     *
     * Supports nested attributes and relationships.
     */
    protected function getRawValue($row): mixed
    {
        $value = data_get($row, $this->name);

        if ($this->relation && str_contains($this->name, '.')) {

            $parts = explode('.', $this->name);

            $value = data_get(
                $row,
                $this->relation . '.' . implode('.', $parts)
            );
        }

        return $value;
    }

    /**
     * Retrieve the formatted column value.
     */
    public function getValue($row): mixed
    {
        $value = $this->getRawValue($row);

        if ($this->format) {
            $value = call_user_func($this->format, $value, $row);
        }

        return $value;
    }

    /**
     * Render the column cell.
     *
     * Must be implemented by concrete column types.
     */
    abstract public function render($row): string;

    /**
     * Convert column configuration to array form.
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'label' => $this->label,
            'sortable' => $this->sortable,
            'searchable' => $this->searchable,
            'hidden' => $this->hidden,
            'align' => $this->align,
            'width' => $this->width,
        ];
    }
}
