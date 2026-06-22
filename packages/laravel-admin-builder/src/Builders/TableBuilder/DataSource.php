<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use NovinTech\AdminBuilder\Builders\TableBuilder\Security\InputSanitizer;

/**
 * Class DataSource
 *
 * Provides a unified abstraction layer for handling different
 * types of data sources within the table builder system.
 *
 * Supported sources:
 * - Eloquent Builder
 * - Query Builder
 * - Collection
 *
 * Responsibilities:
 * - Apply search conditions
 * - Apply filters
 * - Apply sorting
 * - Handle pagination
 * - Normalize behavior across different source types
 *
 * This allows the table builder to work with various data providers
 * without needing separate logic for each type.
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder
 */
class DataSource
{
    public const TYPE_ELOQUENT = 'eloquent';
    public const TYPE_QUERY = 'query';
    public const TYPE_COLLECTION = 'collection';

    /**
     * Current source type.
     *
     * @var string
     */
    protected string $type;

    /**
     * Underlying data source.
     *
     * @var EloquentBuilder|QueryBuilder|Collection
     */
    protected $source;

    /**
     * Associated model class (Eloquent only).
     *
     * @var string|null
     */
    protected ?string $modelClass = null;

    /**
     * Allowed sortable columns.
     *
     * Prevents unsafe user-provided column names.
     *
     * @var array<int, string>
     */
    protected array $allowedSortColumns = [];

    /**
     * Allowed filterable columns.
     *
     * @var array<int, string>
     */
    protected array $allowedFilterColumns = [];

    /**
     * Input sanitizer instance.
     *
     * @var InputSanitizer
     */
    protected InputSanitizer $sanitizer;

    /**
     * DataSource constructor.
     *
     * @param mixed $source
     * @param string $type
     */
    private function __construct($source, string $type)
    {
        $this->source = $source;
        $this->type = $type;
        $this->sanitizer = new InputSanitizer();

        if ($type === self::TYPE_ELOQUENT && $source instanceof EloquentBuilder) {
            $this->modelClass = get_class($source->getModel());
        }
    }

    /**
     * Create a data source from an Eloquent model or builder.
     *
     * @param string|EloquentBuilder $model
     */
    public static function eloquent(string|EloquentBuilder $model): self
    {
        if (is_string($model)) {
            $model = app($model)->newQuery();
        }

        return new self($model, self::TYPE_ELOQUENT);
    }

    /**
     * Create a data source from a query builder.
     */
    public static function query(QueryBuilder $query): self
    {
        return new self($query, self::TYPE_QUERY);
    }

    /**
     * Create a data source from a collection.
     */
    public static function collect(Collection $collection): self
    {
        return new self($collection, self::TYPE_COLLECTION);
    }

    /**
     * Automatically detect and create the appropriate data source.
     *
     * @param mixed $source
     * @throws \InvalidArgumentException
     */
    public static function from($source): self
    {
        if ($source instanceof EloquentBuilder) {
            return self::eloquent($source);
        }

        if ($source instanceof QueryBuilder) {
            return self::query($source);
        }

        if ($source instanceof Collection) {
            return self::collect($source);
        }

        if (is_array($source)) {
            return self::collect(collect($source));
        }

        if (is_string($source) && class_exists($source)) {
            return self::eloquent($source);
        }

        throw new \InvalidArgumentException('Invalid data source type');
    }

    /**
     * Define which columns can be sorted.
     */
    public function setAllowedSortColumns(array $columns): self
    {
        $this->allowedSortColumns = $columns;

        return $this;
    }

    /**
     * Define which columns can be filtered.
     */
    public function setAllowedFilterColumns(array $columns): self
    {
        $this->allowedFilterColumns = $columns;

        return $this;
    }

    /** Get source type */
    public function getType(): string { return $this->type; }

    /** Get underlying source */
    public function getSource() { return $this->source; }

    /** Get related model class */
    public function getModelClass(): ?string { return $this->modelClass; }

    /**
     * Apply global search across multiple columns.
     *
     * Supports relationship search using dot notation:
     * example: "user.name"
     */
    public function applySearch(string $search, array $columns): self
    {
        if (empty($search) || empty($columns)) {
            return $this;
        }

        $search = $this->sanitizer->sanitizeSearch($search);

        if (empty($search)) {
            return $this;
        }

        $validColumns = [];

        foreach ($columns as $column) {
            if (in_array($column, $this->allowedFilterColumns)) {
                $validColumns[] = $column;
            }
        }

        if (empty($validColumns)) {
            return $this;
        }

        if ($this->type === self::TYPE_COLLECTION) {

            $this->source = $this->source->filter(function ($item) use ($search, $validColumns) {

                foreach ($validColumns as $column) {
                    $value = data_get($item, $column);

                    if (str_contains(strtolower($value), strtolower($search))) {
                        return true;
                    }
                }

                return false;

            })->values();

        } else {

            $this->source->where(function ($query) use ($validColumns, $search) {

                foreach ($validColumns as $column) {

                    if (str_contains($column, '.')) {

                        if ($this->type === self::TYPE_ELOQUENT) {

                            [$relation, $field] = explode('.', $column, 2);

                            $query->orWhereHas($relation, function ($q) use ($field, $search) {
                                $q->where($field, 'like', "%{$search}%");
                            });
                        }

                    } else {

                        $query->orWhere($column, 'like', "%{$search}%");

                    }
                }

            });

        }

        return $this;
    }

    /**
     * Apply a filter condition.
     *
     * Supports common operators and relationship filters.
     */
    public function applyFilter(string $column, $value, string $operator = '='): self
    {
        if ($value === null || $value === '') {
            return $this;
        }

        if (!in_array($column, $this->allowedFilterColumns)) {
            return $this;
        }

        $allowedOperators = [
            '=', '!=', '>', '<', '>=', '<=',
            'like', 'not like', 'in', 'not in', 'between'
        ];

        if (!in_array($operator, $allowedOperators)) {
            $operator = '=';
        }

        $value = $this->sanitizer->sanitizeFilterValue($value, $operator);

        if ($this->type === self::TYPE_COLLECTION) {

            $this->source = $this->source->filter(function ($item) use ($column, $value, $operator) {

                $itemValue = data_get($item, $column);

                return match ($operator) {
                    '=' => $itemValue == $value,
                    '!=' => $itemValue != $value,
                    '>' => $itemValue > $value,
                    '>=' => $itemValue >= $value,
                    '<' => $itemValue < $value,
                    '<=' => $itemValue <= $value,
                    'like' => str_contains(strtolower($itemValue), strtolower($value)),
                    'in' => in_array($itemValue, (array) $value),
                    'between' => $itemValue >= $value[0] && $itemValue <= $value[1],
                    default => $itemValue == $value,
                };

            })->values();

        } else {

            if (str_contains($column, '.')) {

                if ($this->type === self::TYPE_ELOQUENT) {

                    [$relation, $field] = explode('.', $column, 2);

                    $this->source->whereHas($relation, function ($q) use ($field, $operator, $value) {
                        $this->buildWhereCondition($q, $field, $operator, $value);
                    });

                    return $this;
                }
            }

            $this->buildWhereCondition($this->source, $column, $operator, $value);
        }

        return $this;
    }

    /**
     * Build a where condition for the query builder.
     */
    protected function buildWhereCondition($query, string $column, string $operator, $value): void
    {
        match ($operator) {
            'like' => $query->where($column, 'like', "%{$value}%"),
            'not like' => $query->where($column, 'not like', "%{$value}%"),
            'in' => $query->whereIn($column, (array) $value),
            'not in' => $query->whereNotIn($column, (array) $value),
            'between' => $query->whereBetween($column, $value),
            default => $query->where($column, $operator, $value),
        };
    }

    /**
     * Apply sorting to the data source.
     */
    public function applySort(string $column, string $direction = 'asc'): self
    {
        if (!in_array($column, $this->allowedSortColumns)) {
            return $this;
        }

        $direction = $this->sanitizer->sanitizeDirection($direction);

        if ($this->type === self::TYPE_COLLECTION) {

            $this->source = $this->source->sortBy(
                fn($item) => data_get($item, $column),
                SORT_REGULAR,
                $direction === 'desc'
            );

        } else {

            $this->source->orderBy($column, $direction);

        }

        return $this;
    }

    /**
     * Paginate the data source.
     */
    public function paginate(int $perPage = 15, ?int $page = null): LengthAwarePaginator
    {
        $perPage = $this->sanitizer->sanitizePerPage($perPage);
        $page = $this->sanitizer->sanitizePage($page ?? request('page', 1));

        if ($this->type === self::TYPE_COLLECTION) {

            $items = $this->source->forPage($page, $perPage);

            return new Paginator(
                $items,
                $this->source->count(),
                $perPage,
                $page,
                [
                    'path' => request()->url(),
                    'query' => request()->query(),
                ]
            );
        }

        return $this->source->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Retrieve the results as a collection.
     */
    public function get(): Collection
    {
        if ($this->type === self::TYPE_COLLECTION) {
            return $this->source;
        }

        return collect($this->source->get());
    }

    /**
     * Clone the data source.
     *
     * Useful when multiple operations must be applied
     * without mutating the original query.
     */
    public function clone(): self
    {
        if ($this->type === self::TYPE_COLLECTION) {
            return self::collect(clone $this->source);
        }

        return self::eloquent(clone $this->source);
    }
}
