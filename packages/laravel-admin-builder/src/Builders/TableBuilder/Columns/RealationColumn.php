<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Columns;

/**
 * Class RelationColumn
 *
 * Displays a value from a related model using dot notation.
 *
 * This column allows accessing nested relationships without manually
 * transforming the dataset. It relies on Laravel's `data_get()` helper
 * to safely retrieve values from related models.
 *
 * Example:
 *
 * RelationColumn::make('user', 'name')
 * RelationColumn::make('category', 'title')
 * RelationColumn::make('author.profile', 'email')
 *
 * Internally this resolves values like:
 *
 * data_get($row, 'user.name')
 * data_get($row, 'author.profile.email')
 *
 * This column can also be used for sorting through subqueries
 * when supported by the underlying query builder.
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Columns
 */
class RelationColumn extends Column
{
    /**
     * Dot-notated relationship path.
     *
     * Examples:
     * - user
     * - category
     * - author.profile
     *
     * @var string
     */
    protected string $relationPath;

    /**
     * Column name on the related model.
     *
     * Example:
     * name, title, email
     *
     * @var string
     */
    protected string $relatedColumn;

    /**
     * Whether sorting should use a subquery.
     *
     * Subquery sorting is useful when sorting by related model fields
     * without performing explicit joins.
     *
     * @var bool
     */
    protected bool $useSubquerySort = true;

    /**
     * Create a new relation column instance.
     *
     * @param string $relationPath Dot-notated relation path
     * @param string $column Column name on the related model
     */
    public static function make(string $relationPath, string $column): self
    {
        $instance = new self();

        $instance->relationPath = $relationPath;
        $instance->relatedColumn = $column;

        // Column identifier used internally by the table
        $instance->name = $relationPath . '.' . $column;

        // Generate a human-readable label from the column name
        $instance->label = ucfirst(str_replace('_', ' ', $column));

        return $instance;
    }

    /**
     * Get the relation path.
     */
    public function getRelationPath(): string
    {
        return $this->relationPath;
    }

    /**
     * Get the related column name.
     */
    public function getRelatedColumn(): string
    {
        return $this->relatedColumn;
    }

    /**
     * Enable subquery-based sorting.
     *
     * This can be used when sorting by related columns
     * without explicitly joining tables.
     */
    public function useSubquerySort(): self
    {
        $this->useSubquerySort = true;

        return $this;
    }

    /**
     * Retrieve the raw value from the row.
     *
     * Uses Laravel's data_get() helper to safely access nested relations.
     *
     * @param mixed $row
     * @return mixed
     */
    protected function getRawValue($row): mixed
    {
        return data_get($row, $this->relationPath . '.' . $this->relatedColumn);
    }

    /**
     * Render the column value.
     *
     * Escapes the value to prevent XSS and returns a fallback
     * placeholder when the value is empty.
     *
     * @param mixed $row
     * @return string
     */
    public function render($row): string
    {
        $value = $this->getValue($row);

        return $value !== null && $value !== ''
            ? e($value)
            : '-';
    }
}
