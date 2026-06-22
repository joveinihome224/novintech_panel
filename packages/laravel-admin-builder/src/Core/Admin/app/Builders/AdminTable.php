<?php

namespace NovinTech\AdminBuilder\Core\Admin\app\Builders;

use NovinTech\AdminBuilder\Builders\TableBuilder\BaseTable;
use NovinTech\AdminBuilder\Builders\TableBuilder\DataSource;
use NovinTech\AdminBuilder\Builders\TableBuilder\Config\TableConfig;
use NovinTech\AdminBuilder\Builders\TableBuilder\Columns\TextColumn;
use NovinTech\AdminBuilder\Builders\TableBuilder\Columns\BadgeColumn;
use NovinTech\AdminBuilder\Builders\TableBuilder\Filters\SelectFilter;
use NovinTech\AdminBuilder\Builders\TableBuilder\Filters\TextFilter;
use NovinTech\AdminBuilder\Builders\TableBuilder\Filters\NumericFilter;
use NovinTech\AdminBuilder\Builders\TableBuilder\Actions\Action;
use NovinTech\AdminBuilder\Builders\TableBuilder\Actions\BulkActionGroup;
use NovinTech\AdminBuilder\Builders\TableBuilder\Exports\ExcelExport;
use NovinTech\AdminBuilder\Builders\TableBuilder\Exports\CsvExport;
use NovinTech\AdminBuilder\Core\Admin\app\Models\Admin;

class AdminTable extends BaseTable
{
    // ==================== DATA SOURCE ====================

    public function source(): DataSource
    {
        return DataSource::eloquent(Admin::class);
    }

    // ==================== COLUMNS ====================

    public function columns(): array
    {
        return [
            // Full Name - Merged column (first_name + last_name)
            TextColumn::make('first_name')
                ->label(__("core-admin::fields.first_name"))
                ->sortable()
                ->searchable()
                ->mergeWith('last_name', ' '),

            // Last Name - Auto-hidden (only for merge)
            TextColumn::make('last_name')
                ->label(__("core-admin::fields.last_name"))
                ->sortable()
                ->searchable(),

            // Mobile
            TextColumn::make('mobile')
                ->label(__("core-admin::fields.mobile"))
                ->searchable()
                ->sortable()
                ->htmlFormat(fn($v) => "<a href='tel:{$v}' class='text-blue-600 hover:underline'>{$v}</a>"),

            // Sort (ترتیب نمایش)
            TextColumn::make('sort')
                ->label(__("core-admin::fields.sort"))
                ->sortable()
                ->width('80px')
                ->align('center'),

            // Status - Badge column
            BadgeColumn::make('status')
                ->label(__("core-admin::fields.status"))
                ->colors([
                    'active' => 'success',
                    'inactive' => 'danger',
                    'pending' => 'warning',
                    'suspended' => 'secondary',
                ])
                ->variant('light')
                ->icon('fas fa-circle')
                ->sortable(),
        ];
    }

    // ==================== FILTERS ====================

    public function filters(): array
    {
        return [
            // Name filter (searches in first_name and last_name)
            TextFilter::make('name')
                ->label('Name')
                ->placeholder('Search by name...')
                ->rules('min:2|max:50')
                ->query(function($query, $value) {
                    $query->where(function($q) use ($value) {
                        $q->where('first_name', 'like', "%{$value}%")
                          ->orWhere('last_name', 'like', "%{$value}%");
                    });
                }),

            // Mobile filter
            TextFilter::make('mobile')
                ->label('Mobile')
                ->placeholder('Search by mobile...')
                ->inputType('tel'),

            // Status filter
            SelectFilter::make('status')
                ->label('Status')
                ->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                    'pending' => 'Pending',
                    'suspended' => 'Suspended',
                ])
                ->placeholder('All Status'),


        ];
    }

    // ==================== ROW ACTIONS ====================

    public function actions(): array
    {
        return [
            // View action
            Action::make('View')
                ->asLink("#")
                ->icon('fas fa-eye')
                ->color('info')
                ->size('sm'),

            // Edit action
            Action::make('Edit')
                ->asLink("#")
                ->icon('fas fa-edit')
                ->color('primary')
                ->size('sm'),

            // Delete action
            Action::make('Delete')
                ->asDelete()
                ->confirm('Are you sure you want to delete this admin?')
                ->icon('fas fa-trash-alt')
                ->color('danger')
                ->size('sm')
                ->onSuccess('reload'),

            // Toggle status - AJAX
            Action::make('Toggle Status')
                ->asAjax(function($params) {
                    $admin = $params['row'];
                    $newStatus = $admin->status === 'active' ? 'inactive' : 'active';
                    $admin->update(['status' => $newStatus]);
                    return [
                        'message' => "Admin status changed to {$newStatus}",
                        'reload' => true,
                    ];
                })
                ->icon('fas fa-toggle-on')
                ->color('warning')
                ->size('sm')
                ->confirm('Change admin status?')
                ->permission('update_admins')
                ->loadingText('Updating...'),
        ];
    }

    // ==================== BULK ACTIONS ====================

    // public function bulkActions(): array
    // {
    //     return [
    //         // Activate selected
    //         Action::make('Activate Selected')
    //             ->asAjax(function($params) {
    //                 $ids = $params['extra']['ids'] ?? [];
    //                 $count = Admin::whereIn('id', $ids)->update(['status' => 'active']);
    //                 return ['message' => "{$count} admins activated."];
    //             })
    //             ->icon('fas fa-check-circle')
    //             ->color('success')
    //             ->confirm('Activate selected admins?')
    //             ->permission('bulk_update_admins'),

    //         // Deactivate selected
    //         Action::make('Deactivate Selected')
    //             ->asAjax(function($params) {
    //                 $ids = $params['extra']['ids'] ?? [];
    //                 $count = Admin::whereIn('id', $ids)->update(['status' => 'inactive']);
    //                 return ['message' => "{$count} admins deactivated."];
    //             })
    //             ->icon('fas fa-ban')
    //             ->color('warning')
    //             ->confirm('Deactivate selected admins?')
    //             ->permission('bulk_update_admins'),

    //         // Delete selected
    //         Action::make('Delete Selected')
    //             ->asAjax(function($params) {
    //                 $ids = $params['extra']['ids'] ?? [];
    //                 $count = Admin::whereIn('id', $ids)->delete();
    //                 return ['message' => "{$count} admins deleted."];
    //             })
    //             ->icon('fas fa-trash-alt')
    //             ->color('danger')
    //             ->confirm('Delete selected admins?')
    //             ->permission('bulk_delete_admins'),

    //         // Export selected
    //         BulkActionGroup::make('Export')
    //             ->icon('fas fa-download')
    //             ->color('success')
    //             ->add(
    //                 Action::make('Excel')
    //                     ->asAjax(function($params) {
    //                         $ids = $params['extra']['ids'] ?? [];
    //                         session()->put('export_ids', $ids);
    //                         return ['message' => 'Preparing Excel export...', 'redirect' => route('panel.table.export', ['format' => 'excel'])];
    //                     })
    //                     ->icon('fas fa-file-excel')
    //             )
    //             ->add(
    //                 Action::make('CSV')
    //                     ->asAjax(function($params) {
    //                         $ids = $params['extra']['ids'] ?? [];
    //                         session()->put('export_ids', $ids);
    //                         return ['message' => 'Preparing CSV export...', 'redirect' => route('panel.table.export', ['format' => 'csv'])];
    //                     })
    //                     ->icon('fas fa-file-csv')
    //             ),
    //     ];
    // }

    // ==================== TOOLBAR BUTTONS ====================

    // public function toolbarButtons(): array
    // {
    //     return [
    //         // Create Admin button
    //         Action::make('Create Admin')
    //             // ->asLink(route('admin.admins.create'))
    //             ->icon('fas fa-plus')
    //             ->color('success')
    //             ->size('sm'),
    //             // ->permission('create_admins'),

    //         // Refresh button
    //         Action::make('Refresh')
    //             ->asLink(request()->url())
    //             ->icon('fas fa-sync-alt')
    //             ->color('info')
    //             ->size('sm'),

    //         // Export all
    //         Action::make('Export All')
    //             ->asLink(route('panel.table.export', ['format' => 'excel']))
    //             ->icon('fas fa-file-excel')
    //             ->color('success')
    //             ->size('sm'),
    //             // ->permission('export_admins'),

    //         // Export CSV
    //         Action::make('Export CSV')
    //             ->asLink(route('panel.table.export', ['format' => 'csv']))
    //             ->icon('fas fa-file-csv')
    //             ->color('info')
    //             ->size('sm'),
    //             // ->permission('export_admins'),
    //     ];
    // }

    // ==================== EXPORTS ====================

    // public function exports(): array
    // {
    //     return [
    //         ExcelExport::make('admins')
    //             ->format('xlsx')
    //             ->formatColumn('first_name', fn($v) => $v)
    //             ->formatColumn('last_name', fn($v) => $v)
    //             ->formatColumn('status', fn($v) => ucfirst($v)),

    //         CsvExport::make('admins')
    //             ->format('csv'),
    //     ];
    // }

    // ==================== SEARCHABLE ====================

    public function searchable(): array
    {
        return ['first_name', 'last_name', 'mobile'];
    }

    // ==================== DEFAULT SORT ====================

    public function defaultSort(): ?array
    {
        return ['sort', 'asc'];
    }

    // ==================== QUERY MODIFICATION ====================

    // public function modifyQuery($query)
    // {
    //     // Exclude super admin if needed
    //     return $query->where('role', '!=', 'super_admin');
    // }

    // ==================== TABLE METADATA ====================

    public function title(): string
    {
        return 'Admins Management';
    }

    public function canCreate(): bool
    {
        return auth(config("adminbuilder.guard"))->user()->can('create_admins');
    }

    public function createUrl(): ?string
    {
        return route('admin.admins.create');
    }

    // ==================== CONFIGURATION ====================

    public function getConfig(): TableConfig
    {
        return parent::getConfig()
            ->sorting(true)
            ->search(true)
            ->filters(true)
            ->pagination(true)
            ->export(true)
            ->actions(true)
            ->bulkActions(true)
            ->toolbar(true)
            ->columnVisibility(false)
            ->responsive(true)
            ->persistState(true);
    }

    public function getPerPageOptions(): array
    {
        return [10, 25, 50, 100];
    }

    public function perPage(): int
    {
        return 25;
    }
}
