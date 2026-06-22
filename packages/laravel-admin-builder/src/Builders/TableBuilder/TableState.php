<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder;

use Illuminate\Support\Facades\Session;

/**
 * Class TableState
 *
 * Manages persistent state for table components such as:
 * - Sorting
 * - Search queries
 * - Filters
 * - Pagination
 *
 * The state is stored in the Laravel session instead of the URL,
 * allowing cleaner URLs while preserving user preferences between
 * requests.
 *
 * Each table instance is identified by a unique identifier so
 * multiple tables can coexist without conflicting state.
 *
 * Example session structure:
 *
 * panel_table_states = [
 *     "users_table" => [
 *         "sort" => "name",
 *         "direction" => "asc",
 *         "search" => "john",
 *         "filters" => [...],
 *         "per_page" => 25,
 *         "page" => 1
 *     ]
 * ]
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder
 */
class TableState
{
    /**
     * Unique identifier for the table instance.
     *
     * @var string
     */
    protected string $identifier;

    /**
     * Root session key where all table states are stored.
     *
     * @var string
     */
    protected string $sessionKey = 'panel_table_states';

    /**
     * Default state values for a table.
     *
     * @var array<string, mixed>
     */
    protected array $defaults = [
        'sort' => null,
        'direction' => 'asc',
        'search' => '',
        'filters' => [],
        'per_page' => 15,
        'page' => 1,
    ];

    /**
     * Create a new table state manager.
     *
     * @param string $identifier Unique identifier for the table instance.
     */
    public function __construct(string $identifier)
    {
        $this->identifier = $identifier;
    }

    /**
     * Save the table state into the session.
     *
     * The provided state will be merged with default values
     * to ensure missing keys are always populated.
     *
     * @param array<string, mixed> $state
     * @return void
     */
    public function save(array $state): void
    {
        $states = Session::get($this->sessionKey, []);

        $states[$this->identifier] = array_merge($this->defaults, $state);

        Session::put($this->sessionKey, $states);
    }

    /**
     * Retrieve the full state for the current table.
     *
     * Missing keys will be filled with default values.
     *
     * @return array<string, mixed>
     */
    public function get(): array
    {
        $states = Session::get($this->sessionKey, []);

        return array_merge(
            $this->defaults,
            $states[$this->identifier] ?? []
        );
    }

    /**
     * Retrieve a single value from the table state.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getValue(string $key, mixed $default = null): mixed
    {
        return $this->get()[$key] ?? $default;
    }

    /**
     * Set a single value in the table state.
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function setValue(string $key, mixed $value): void
    {
        $state = $this->get();
        $state[$key] = $value;

        $this->save($state);
    }

    /**
     * Reset the table state to default values.
     *
     * @return void
     */
    public function reset(): void
    {
        $this->save($this->defaults);
    }

    /**
     * Remove the table state from the session entirely.
     *
     * @return void
     */
    public function forget(): void
    {
        $states = Session::get($this->sessionKey, []);

        unset($states[$this->identifier]);

        Session::put($this->sessionKey, $states);
    }

    /**
     * Determine whether the table already has stored state.
     *
     * @return bool
     */
    public function hasState(): bool
    {
        $states = Session::get($this->sessionKey, []);

        return isset($states[$this->identifier]);
    }

    /**
     * Get the active sort column.
     */
    public function getSortColumn(): ?string
    {
        return $this->getValue('sort');
    }

    /**
     * Get the active sort direction.
     */
    public function getSortDirection(): string
    {
        return $this->getValue('direction');
    }

    /**
     * Get the search query.
     */
    public function getSearch(): string
    {
        return $this->getValue('search');
    }

    /**
     * Get all active filters.
     *
     * @return array<string, mixed>
     */
    public function getFilters(): array
    {
        return $this->getValue('filters');
    }

    /**
     * Retrieve a single filter value.
     *
     * @param string $name
     * @return mixed
     */
    public function getFilter(string $name): mixed
    {
        return $this->getFilters()[$name] ?? null;
    }

    /**
     * Get pagination size.
     */
    public function getPerPage(): int
    {
        return (int) $this->getValue('per_page');
    }

    /**
     * Get current pagination page.
     */
    public function getPage(): int
    {
        return (int) $this->getValue('page');
    }

    /**
     * Set the current page.
     *
     * Page numbers are always forced to be >= 1.
     */
    public function setPage(int $page): void
    {
        $this->setValue('page', max(1, $page));
    }

    /**
     * Set sorting configuration.
     *
     * @param string|null $column
     * @param string $direction
     */
    public function setSort(?string $column, string $direction = 'asc'): void
    {
        $this->setValue('sort', $column);
        $this->setValue('direction', $direction);
    }

    /**
     * Update search query and reset pagination.
     *
     * @param string $search
     */
    public function setSearch(string $search): void
    {
        $this->setValue('search', $search);

        // Reset page when search changes
        $this->setPage(1);
    }

    /**
     * Set or update a filter value.
     *
     * @param string $name
     * @param mixed $value
     */
    public function setFilter(string $name, mixed $value): void
    {
        $filters = $this->getFilters();

        $filters[$name] = $value;

        $this->setValue('filters', $filters);

        // Reset pagination when filters change
        $this->setPage(1);
    }

    /**
     * Remove a filter from the state.
     *
     * @param string $name
     */
    public function removeFilter(string $name): void
    {
        $filters = $this->getFilters();

        unset($filters[$name]);

        $this->setValue('filters', $filters);

        $this->setPage(1);
    }

    /**
     * Clear all active filters.
     */
    public function clearFilters(): void
    {
        $this->setValue('filters', []);

        $this->setPage(1);
    }

    /**
     * Update pagination size and reset page.
     *
     * @param int $perPage
     */
    public function setPerPage(int $perPage): void
    {
        $this->setValue('per_page', $perPage);

        $this->setPage(1);
    }
}
