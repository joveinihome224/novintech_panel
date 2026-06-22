<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Config;

/**
 * Class TableConfig
 *
 * Defines configurable features for the table builder.
 *
 * This configuration object allows developers to enable or disable
 * various table capabilities such as sorting, searching, filters,
 * pagination, exporting, bulk actions, and responsive behavior.
 *
 * It follows a fluent API style so configuration can be chained:
 *
 * Example:
 *
 * TableConfig::make()
 *      ->sorting()
 *      ->search()
 *      ->filters()
 *      ->pagination()
 *      ->export(false);
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Config
 */
class TableConfig
{
    /**
     * Enable column sorting.
     *
     * @var bool
     */
    protected bool $sortingEnabled = true;

    /**
     * Enable global table search.
     *
     * @var bool
     */
    protected bool $searchEnabled = true;

    /**
     * Enable column filters.
     *
     * @var bool
     */
    protected bool $filtersEnabled = true;

    /**
     * Enable pagination support.
     *
     * @var bool
     */
    protected bool $paginationEnabled = true;

    /**
     * Enable data export functionality.
     *
     * @var bool
     */
    protected bool $exportEnabled = true;

    /**
     * Enable row actions (edit, delete, etc).
     *
     * @var bool
     */
    protected bool $actionsEnabled = true;

    /**
     * Enable bulk actions for multiple rows.
     *
     * @var bool
     */
    protected bool $bulkActionsEnabled = true;

    /**
     * Enable the table toolbar (search, filters, actions).
     *
     * @var bool
     */
    protected bool $toolbarEnabled = true;

    /**
     * Allow users to toggle column visibility.
     *
     * @var bool
     */
    protected bool $columnVisibilityEnabled = false;

    /**
     * Enable responsive table behavior.
     *
     * @var bool
     */
    protected bool $responsiveEnabled = true;

    /**
     * Persist table state (filters, search, pagination)
     * across requests using session storage.
     *
     * @var bool
     */
    protected bool $persistStateEnabled = true;

    /**
     * Create a new TableConfig instance.
     */
    public static function make(): self
    {
        return new self();
    }

    /** Enable or disable sorting */
    public function sorting(bool $enabled = true): self
    {
        $this->sortingEnabled = $enabled;
        return $this;
    }

    /** Enable or disable searching */
    public function search(bool $enabled = true): self
    {
        $this->searchEnabled = $enabled;
        return $this;
    }

    /** Enable or disable filters */
    public function filters(bool $enabled = true): self
    {
        $this->filtersEnabled = $enabled;
        return $this;
    }

    /** Enable or disable pagination */
    public function pagination(bool $enabled = true): self
    {
        $this->paginationEnabled = $enabled;
        return $this;
    }

    /** Enable or disable exporting */
    public function export(bool $enabled = true): self
    {
        $this->exportEnabled = $enabled;
        return $this;
    }

    /** Enable or disable row actions */
    public function actions(bool $enabled = true): self
    {
        $this->actionsEnabled = $enabled;
        return $this;
    }

    /** Enable or disable bulk actions */
    public function bulkActions(bool $enabled = true): self
    {
        $this->bulkActionsEnabled = $enabled;
        return $this;
    }

    /** Enable or disable the toolbar */
    public function toolbar(bool $enabled = true): self
    {
        $this->toolbarEnabled = $enabled;
        return $this;
    }

    /** Enable or disable column visibility controls */
    public function columnVisibility(bool $enabled = true): self
    {
        $this->columnVisibilityEnabled = $enabled;
        return $this;
    }

    /** Enable or disable responsive table behavior */
    public function responsive(bool $enabled = true): self
    {
        $this->responsiveEnabled = $enabled;
        return $this;
    }

    /** Enable or disable persistent table state */
    public function persistState(bool $enabled = true): self
    {
        $this->persistStateEnabled = $enabled;
        return $this;
    }

    /** Determine if sorting is enabled */
    public function isSortingEnabled(): bool
    {
        return $this->sortingEnabled;
    }

    /** Determine if searching is enabled */
    public function isSearchEnabled(): bool
    {
        return $this->searchEnabled;
    }

    /** Determine if filters are enabled */
    public function areFiltersEnabled(): bool
    {
        return $this->filtersEnabled;
    }

    /** Determine if pagination is enabled */
    public function isPaginationEnabled(): bool
    {
        return $this->paginationEnabled;
    }

    /** Determine if export functionality is enabled */
    public function isExportEnabled(): bool
    {
        return $this->exportEnabled;
    }

    /** Determine if row actions are enabled */
    public function areActionsEnabled(): bool
    {
        return $this->actionsEnabled;
    }

    /** Determine if bulk actions are enabled */
    public function areBulkActionsEnabled(): bool
    {
        return $this->bulkActionsEnabled;
    }

    /** Determine if toolbar is enabled */
    public function isToolbarEnabled(): bool
    {
        return $this->toolbarEnabled;
    }

    /** Determine if column visibility controls are enabled */
    public function isColumnVisibilityEnabled(): bool
    {
        return $this->columnVisibilityEnabled;
    }

    /** Determine if responsive mode is enabled */
    public function isResponsiveEnabled(): bool
    {
        return $this->responsiveEnabled;
    }

    /** Determine if state persistence is enabled */
    public function isPersistStateEnabled(): bool
    {
        return $this->persistStateEnabled;
    }
}
