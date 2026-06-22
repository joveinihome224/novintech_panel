<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use NovinTech\AdminBuilder\Builders\TableBuilder\Traits\HandlesExceptions;
use NovinTech\AdminBuilder\Builders\TableBuilder\Security\InputSanitizer;
use NovinTech\AdminBuilder\Builders\TableBuilder\Config\TableConfig;
use NovinTech\AdminBuilder\Builders\TableBuilder\Columns\MergedColumn;
use NovinTech\AdminBuilder\Builders\TableBuilder\Actions\BulkActionGroup;

/**
 * Class BaseTable
 *
 * The core abstraction for building dynamic data tables within the PanelBuilder system.
 * This class provides a full-featured table engine including:
 *
 * - Data source integration (Eloquent, Query Builder, Collection)
 * - Column definitions with full customization
 * - Multi-column sorting with independent controls
 * - Global search across multiple columns
 * - Advanced filtering with various filter types
 * - Pagination with customizable options
 * - Bulk actions (standalone buttons + dropdown groups)
 * - Row-level actions (Edit, Delete, View, Custom AJAX)
 * - Data export (Excel, CSV, PDF)
 * - Toolbar controls (Create, Refresh, Export, Custom)
 * - Session-based state persistence (sorting, filters, pagination)
 * - Multi-table support via unique identifiers
 * - Feature toggles (enable/disable any section)
 * - Security: input sanitization, column whitelisting, CSRF protection
 * - Merged columns with independent sorting per sub-column
 * - Auto-hiding of columns used only for merging
 *
 * Developers should extend this class and implement the required `source()` and
 * `columns()` methods to define how data is retrieved and displayed.
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder
 */
abstract class BaseTable
{
    use HandlesExceptions;

    /**
     * Unique identifier for this table instance.
     * Used for persisting table state and differentiating multiple tables on the same page.
     *
     * @var string|null
     */
    protected ?string $identifier = null;

    /**
     * Table state manager (handles sorting, filters, search, pagination in session).
     *
     * @var TableState|null
     */
    protected ?TableState $state = null;

    /**
     * Table configuration instance for feature toggling.
     *
     * @var TableConfig
     */
    protected TableConfig $config;

    /**
     * Input sanitizer for protecting against XSS and SQL injection.
     *
     * @var InputSanitizer
     */
    protected InputSanitizer $sanitizer;

    /**
     * Whether the table should use AJAX for data loading.
     *
     * @var bool
     */
    protected bool $useAjax = true;

    /**
     * Optional custom title for the table.
     *
     * @var string|null
     */
    protected ?string $title = null;

    /**
     * Initialize configuration and input sanitizer.
     */
    public function __construct()
    {
        $this->sanitizer = new InputSanitizer();
        $this->config = new TableConfig();
    }

    // ============================================================
    // ABSTRACT METHODS (Must be implemented by child classes)
    // ============================================================

    /**
     * Define the table's data source.
     *
     * Can return:
     * - Eloquent Builder: DataSource::eloquent(User::class)
     * - Query Builder: DataSource::query(DB::table('users'))
     * - Collection: DataSource::collect(collect([...]))
     *
     * @return DataSource
     */
    abstract public function source(): DataSource;

    /**
     * Define the table columns.
     *
     * Each column must be an instance of a Column class (TextColumn, BadgeColumn, etc.).
     * You can also use MergedColumn to combine multiple columns into one.
     *
     * @return array
     */
    abstract public function columns(): array;

    // ============================================================
    // OPTIONAL CONFIGURATION METHODS (Override as needed)
    // ============================================================

    /**
     * Define table filters.
     *
     * Supported filters: SelectFilter, TextFilter, DateRangeFilter, NumericFilter, ChainedSelectFilter.
     *
     * @return array
     */
    public function filters(): array
    {
        return [];
    }

    /**
     * Define row-level actions (Edit, Delete, View, Custom).
     *
     * Supports: link, form, and AJAX actions with confirmation and permission checks.
     *
     * @return array
     */
    public function actions(): array
    {
        return [];
    }

    /**
     * Define bulk actions (standalone buttons or dropdown groups).
     *
     * Use Action for standalone buttons and BulkActionGroup for dropdown menus.
     *
     * @return array
     */
    public function bulkActions(): array
    {
        return [];
    }

    /**
     * Define custom toolbar buttons (Create, Refresh, Export, etc.).
     *
     * @return array
     */
    public function toolbarButtons(): array
    {
        return [];
    }

    /**
     * Define available export formats.
     *
     * Supported: ExcelExport, CsvExport, PdfExport.
     *
     * @return array
     */
    public function exports(): array
    {
        return [];
    }

    /**
     * Define columns that are searchable in the global search box.
     *
     * Supports dot notation for relations (e.g., 'user.name').
     *
     * @return array
     */
    public function searchable(): array
    {
        return [];
    }

    /**
     * Define default sorting for the table.
     *
     * Returns an array: ['column', 'direction'] where direction is 'asc' or 'desc'.
     *
     * @return array|null
     */
    public function defaultSort(): ?array
    {
        return null;
    }

    /**
     * Default number of items per page.
     *
     * @return int
     */
    public function perPage(): int
    {
        return 15;
    }

    /**
     * Available per-page pagination options for the user to select.
     *
     * @return array
     */
    public function getPerPageOptions(): array
    {
        return [15, 25, 50, 100];
    }

    /**
     * Determine whether the table should show a "Create" button.
     *
     * @return bool
     */
    public function canCreate(): bool
    {
        return false;
    }

    /**
     * URL for the "Create" button (if canCreate() returns true).
     *
     * @return string|null
     */
    public function createUrl(): ?string
    {
        return null;
    }

    /**
     * Modify the underlying query before data is fetched.
     *
     * Use this method to add custom joins, where conditions, or scopes.
     *
     * @param mixed $query
     * @return mixed
     */
    public function modifyQuery($query)
    {
        return $query;
    }

    /**
     * Get the table title (defaults to class basename).
     *
     * @return string
     */
    public function title(): string
    {
        return $this->title ?? class_basename(static::class);
    }

    /**
     * Set a custom table title.
     *
     * @param string $title
     * @return $this
     */
    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    // ============================================================
    // CONFIGURATION METHODS
    // ============================================================

    /**
     * Get the table configuration instance.
     *
     * @return TableConfig
     */
    public function getConfig(): TableConfig
    {
        return $this->config;
    }

    /**
     * Set the table configuration instance.
     *
     * @param TableConfig $config
     * @return $this
     */
    public function setConfig(TableConfig $config): self
    {
        $this->config = $config;
        return $this;
    }

    /**
     * Disable AJAX mode (use traditional form submission instead).
     *
     * @return $this
     */
    public function withoutAjax(): self
    {
        $this->useAjax = false;
        return $this;
    }

    /**
     * Check if the table is using AJAX mode.
     *
     * @return bool
     */
    public function isUsingAjax(): bool
    {
        return $this->useAjax;
    }

    // ============================================================
    // IDENTIFIER & STATE MANAGEMENT
    // ============================================================

    /**
     * Set or generate a unique identifier for this table instance.
     *
     * This identifier is used to store and retrieve table state (sorting, filters, etc.)
     * from the session. If multiple tables are on the same page, each must have a unique identifier.
     *
     * @param string|null $id
     * @return $this
     */
    public function identifier(?string $id = null): self
    {
        if ($id) {
            $this->identifier = $id;
        }

        if (!$this->identifier) {
            $this->identifier = md5(static::class);
        }

        if ($this->config->isPersistStateEnabled()) {
            $this->state = new TableState($this->identifier);
        }

        return $this;
    }

    /**
     * Create a new table instance with an optional identifier.
     *
     * @param string|null $identifier
     * @return static
     */
    public static function make(?string $identifier = null): static
    {
        $instance = new static();
        $instance->identifier($identifier);
        return $instance;
    }

    /**
     * Retrieve the persisted table state from the session.
     *
     * @return array
     */
    protected function getState(): array
    {
        if (!$this->config->isPersistStateEnabled() || !$this->state) {
            return [];
        }

        return $this->state->get();
    }

    /**
     * Save the current table state to the session.
     *
     * @param array $state
     * @return void
     */
    protected function saveState(array $state): void
    {
        if ($this->config->isPersistStateEnabled() && $this->state) {
            $this->state->save($state);
        }
    }

    /**
     * Reset the table state to default values.
     *
     * @return void
     */
    public function resetState(): void
    {
        if ($this->state) {
            $this->state->reset();
        }
    }

    // ============================================================
    // REQUEST HANDLING
    // ============================================================

    /**
     * Apply request parameters to the table state.
     *
     * Handles:
     * - Sorting (sort, direction)
     * - Global search (search)
     * - Filters (filters array)
     * - Pagination (per_page, page)
     * - Reset (reset flag)
     *
     * @param Request $request
     * @return void
     */
    public function applyFromRequest(Request $request): void
    {
        if (!$this->config->isPersistStateEnabled() || !$this->state) {
            return;
        }

        // Sorting
        if ($request->has('sort') && $this->config->isSortingEnabled()) {
            $sort = $request->get('sort');
            $direction = $request->get('direction', 'asc');

            if (in_array($sort, $this->getAllowedSortColumns())) {
                $this->state->setSort($sort, $direction);
            }
        }

        // Global search
        if ($request->has('search') && $this->config->isSearchEnabled()) {
            $search = $this->sanitizer->sanitizeSearch($request->get('search', ''));
            $this->state->setSearch($search);
        }

        // Filters
        if ($request->has('filters') && $this->config->areFiltersEnabled()) {
            $filters = $request->get('filters', []);

            foreach ($filters as $name => $value) {
                if ($value !== null && $value !== '') {
                    $this->state->setFilter($name, $value);
                } else {
                    $this->state->removeFilter($name);
                }
            }
        }

        // Per page
        if ($request->has('per_page') && $this->config->isPaginationEnabled()) {
            $perPage = (int) $request->get('per_page');

            if (in_array($perPage, $this->getPerPageOptions())) {
                $this->state->setPerPage($perPage);
            }
        }

        // Page number
        if ($request->has('page') && $this->config->isPaginationEnabled()) {
            $this->state->setPage((int) $request->get('page'));
        }

        // Reset all state
        if ($request->has('reset')) {
            $this->state->reset();
        }
    }

    // ============================================================
    // GETTERS (Current values from state)
    // ============================================================

    /**
     * Get the current sort column from state.
     *
     * @return string|null
     */
    public function getCurrentSort(): ?string
    {
        if (!$this->config->isSortingEnabled()) {
            return null;
        }

        if ($this->state) {
            return $this->state->getSortColumn();
        }

        return $this->defaultSort()[0] ?? null;
    }

    /**
     * Get the current sort direction from state.
     *
     * @return string
     */
    public function getCurrentDirection(): string
    {
        if (!$this->config->isSortingEnabled()) {
            return 'asc';
        }

        if ($this->state) {
            return $this->sanitizer->sanitizeDirection($this->state->getSortDirection());
        }

        return $this->defaultSort()[1] ?? 'asc';
    }

    /**
     * Get the current global search term from state.
     *
     * @return string
     */
    public function getCurrentSearch(): string
    {
        if (!$this->config->isSearchEnabled()) {
            return '';
        }

        if ($this->state) {
            return $this->state->getSearch();
        }

        return '';
    }

    /**
     * Get the current active filters from state.
     *
     * @return array
     */
    public function getCurrentFilters(): array
    {
        if (!$this->config->areFiltersEnabled()) {
            return [];
        }

        if ($this->state) {
            return $this->state->getFilters();
        }

        return [];
    }

    /**
     * Get a specific filter value by name.
     *
     * @param string $name
     * @return mixed
     */
    public function getFilterValue(string $name): mixed
    {
        return $this->getCurrentFilters()[$name] ?? null;
    }

    /**
     * Get the current page number from state.
     *
     * @return int
     */
    public function getCurrentPage(): int
    {
        if (!$this->config->isPaginationEnabled()) {
            return 1;
        }

        if ($this->state) {
            return $this->state->getPage();
        }

        return 1;
    }

    /**
     * Get the current items-per-page value from state.
     *
     * @return int
     */
    public function getCurrentPerPage(): int
    {
        if (!$this->config->isPaginationEnabled()) {
            return $this->perPage();
        }

        if ($this->state) {
            return $this->sanitizer->sanitizePerPage($this->state->getPerPage());
        }

        return $this->perPage();
    }

    // ============================================================
    // COLUMN WHITELIST (Security)
    // ============================================================

    /**
     * Get the list of columns that are allowed for sorting.
     *
     * This is automatically extracted from the column definitions.
     * For MergedColumn, it includes all sortable sub-columns.
     *
     * @return array
     */
    public function getAllowedSortColumns(): array
    {
        $columns = [];

        foreach ($this->columns() as $column) {
            if ($column->isSortable()) {
                if ($column instanceof MergedColumn) {
                    foreach ($column->getSortableColumns() as $sortable) {
                        $columns[] = $sortable['column'];
                    }
                } else {
                    $columns[] = $column->getName();
                }
            }
        }

        return array_unique($columns);
    }

    /**
     * Get the list of columns that are allowed for filtering.
     *
     * This is automatically extracted from the filter definitions.
     *
     * @return array
     */
    public function getAllowedFilterColumns(): array
    {
        $columns = [];

        foreach ($this->filters() as $filter) {
            $columns[] = $filter->getColumn();
        }

        return array_unique($columns);
    }

    // ============================================================
    // FEATURE FLAGS (Helper methods)
    // ============================================================

    /**
     * Check if the table has active filters applied.
     *
     * @return bool
     */
    public function hasActiveFilters(): bool
    {
        return $this->config->areFiltersEnabled() && !empty($this->getCurrentFilters());
    }

    /**
     * Check if the table has search functionality enabled and columns defined.
     *
     * @return bool
     */
    public function isSearchable(): bool
    {
        return $this->config->isSearchEnabled() && !empty($this->searchable());
    }

    /**
     * Check if the table has any row actions defined.
     *
     * @return bool
     */
    public function hasActions(): bool
    {
        return $this->config->areActionsEnabled() && !empty($this->actions());
    }

    /**
     * Check if the table has any bulk actions defined.
     *
     * @return bool
     */
    public function hasBulkActions(): bool
    {
        return $this->config->areBulkActionsEnabled() && !empty($this->bulkActions());
    }

    /**
     * Check if the table has any export options defined.
     *
     * @return bool
     */
    public function hasExports(): bool
    {
        return $this->config->isExportEnabled() && !empty($this->exports());
    }

    /**
     * Check if the table has any toolbar buttons defined.
     *
     * @return bool
     */
    public function hasToolbarButtons(): bool
    {
        return $this->config->isToolbarEnabled() && !empty($this->toolbarButtons());
    }

    // ============================================================
    // COLUMN RESOLVING
    // ============================================================

    /**
     * Resolve all columns, including MergedColumn dependencies.
     *
     * This resolves string column names in MergedColumn to actual Column instances.
     *
     * @return array
     */
    public function getResolvedColumns(): array
    {
        $columns = $this->columns();

        foreach ($columns as $column) {
            if ($column instanceof MergedColumn) {
                $column->resolveColumns($columns);
            }
        }

        return $columns;
    }

    /**
     * Get only the visible columns (excluding hidden ones and merged-only columns).
     *
     * Columns that are only used for merging are automatically hidden.
     *
     * @return array
     */
    public function getVisibleColumns(): array
    {
        $columns = $this->getResolvedColumns();

        $mergedOnlyNames = [];
        foreach ($columns as $col) {
            if ($col instanceof MergedColumn) {
                $mergedOnlyNames = array_merge($mergedOnlyNames, $col->getMergedOnlyColumnNames());
            }
        }

        return array_filter($columns, function ($col) use ($mergedOnlyNames) {
            if ($col instanceof MergedColumn) {
                return !$col->isHidden();
            }
            return !$col->isHidden() && !in_array($col->getName(), $mergedOnlyNames);
        });
    }

    // ============================================================
    // BULK ACTIONS
    // ============================================================

    /**
     * Get all bulk actions, including those inside groups.
     *
     * @return array
     */
    public function getAllBulkActions(): array
    {
        $actions = [];

        foreach ($this->bulkActions() as $item) {
            if ($item instanceof BulkActionGroup) {
                $actions[] = $item;
            } else {
                $actions[] = $item;
            }
        }

        return $actions;
    }

    /**
     * Get a flat list of all bulk actions (expands groups).
     *
     * @return array
     */
    public function getFlatBulkActions(): array
    {
        $actions = [];

        foreach ($this->bulkActions() as $item) {
            if ($item instanceof BulkActionGroup) {
                $actions = array_merge($actions, $item->getActions());
            } else {
                $actions[] = $item;
            }
        }

        return $actions;
    }

    /**
     * Execute a bulk action by class name.
     *
     * @param string $action
     * @param array $ids
     * @param Request $request
     * @return array
     */
    public function executeBulkAction(string $action, array $ids, Request $request): array
    {
        foreach ($this->getFlatBulkActions() as $bulkAction) {
            if (get_class($bulkAction) === $action) {
                return $bulkAction->execute($this, $ids, $request);
            }
        }

        return ['success' => false, 'message' => 'Bulk action not found'];
    }

    // ============================================================
    // DATA SOURCE
    // ============================================================

    /**
     * Get the data source instance.
     *
     * @return DataSource
     */
    public function getDataSource(): DataSource
    {
        return $this->source();
    }

    // ============================================================
    // DATA RETRIEVAL
    // ============================================================

    /**
     * Retrieve paginated data for the table.
     *
     * Applies search, filters, sorting, and pagination.
     * Handles exceptions gracefully via tryOrFail.
     *
     * @return LengthAwarePaginator
     */
    public function getData(): LengthAwarePaginator
    {
        $result = $this->tryOrFail(function () {
            $dataSource = $this->getDataSource()->clone();

            $dataSource->setAllowedSortColumns($this->getAllowedSortColumns());
            $dataSource->setAllowedFilterColumns($this->getAllowedFilterColumns());

            $source = $dataSource->getSource();
            $modifiedSource = $this->modifyQuery($source);

            if ($modifiedSource !== $source) {
                $dataSource = DataSource::from($modifiedSource);
            }

            // Apply search
            if ($search = $this->getCurrentSearch()) {
                $dataSource->applySearch($search, $this->searchable());
            }

            // Apply filters
            foreach ($this->filters() as $filter) {
                if ($value = $this->getFilterValue($filter->getName())) {
                    $filter->apply($dataSource->getSource(), $value);
                }
            }

            // Apply sorting
            if ($sort = $this->getCurrentSort()) {
                $dataSource->applySort($sort, $this->getCurrentDirection());
            } elseif ($defaultSort = $this->defaultSort()) {
                $dataSource->applySort($defaultSort[0], $defaultSort[1] ?? 'asc');
            }

            // Apply pagination
            if ($this->config->isPaginationEnabled()) {
                return $dataSource->paginate($this->getCurrentPerPage(), $this->getCurrentPage());
            }

            return $dataSource->paginate($this->perPage(), 1);
        }, ['table' => static::class]);

        // If an error occurred, tryOrFail returns null.
        // Return an empty paginator to prevent type errors.
        if ($result === null) {
            return new LengthAwarePaginator(
                [],                           // items
                0,                            // total
                $this->getCurrentPerPage(),   // perPage
                1                             // currentPage
            );
        }

        return $result;
    }

    // ============================================================
    // EXPORT
    // ============================================================

    /**
     * Export table data to the specified format.
     *
     * Supported formats: excel, csv, pdf.
     *
     * @param string $format
     * @return \Symfony\Component\HttpFoundation\Response
     * @throws \Exception
     */
    public function export(string $format): \Symfony\Component\HttpFoundation\Response
    {
        return $this->tryOrFail(function () use ($format) {
            $dataSource = $this->getDataSource()->clone();

            // Apply search
            if ($search = $this->getCurrentSearch()) {
                $dataSource->applySearch($search, $this->searchable());
            }

            // Apply filters
            foreach ($this->filters() as $filter) {
                if ($value = $this->getFilterValue($filter->getName())) {
                    $filter->apply($dataSource->getSource(), $value);
                }
            }

            // Apply sorting
            if ($sort = $this->getCurrentSort()) {
                $dataSource->applySort($sort, $this->getCurrentDirection());
            }

            // Find and execute the matching export
            foreach ($this->exports() as $export) {
                if ($export->format === $format) {
                    return $export->export($dataSource->getSource(), $this->getVisibleColumns());
                }
            }

            throw new \Exception("Export format '{$format}' not supported");
        });
    }

    // ============================================================
    // RENDER
    // ============================================================

    /**
     * Render the table view.
     *
     * Returns the compiled Blade view containing the full table UI.
     *
     * @return string
     */
    public function render(): string
    {
        $data = $this->getData();
        $columns = $this->getVisibleColumns();

        return view('core::builders.table.table', [
            'table' => $this,
            'data' => $data,
            'columns' => $columns,
            'filters' => $this->filters(),
            'actions' => $this->actions(),
            'bulkActions' => $this->getAllBulkActions(),
            'toolbarButtons' => $this->toolbarButtons(),
            'exports' => $this->exports(),
            'identifier' => $this->identifier,
            'currentSort' => $this->getCurrentSort(),
            'currentDirection' => $this->getCurrentDirection(),
            'currentSearch' => $this->getCurrentSearch(),
            'currentFilters' => $this->getCurrentFilters(),
            'perPageOptions' => $this->getPerPageOptions(),
            'hasActiveFilters' => $this->hasActiveFilters(),
            'isSearchable' => $this->isSearchable(),
            'total' => $data->total(),
            'from' => $data->firstItem(),
            'to' => $data->lastItem(),
            'useAjax' => $this->useAjax,
        ])->render();
    }
}
