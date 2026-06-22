@php
    $tableConfig = $table->getConfig();
    $tablePrefix = $identifier;
    $hasBulkActions = count($bulkActions) > 0;
    $hasFilter = count($filters) > 0 && session()->has($tablePrefix . '_table_filters') && count(session()->get($tablePrefix . '_table_filters')) > 0;
@endphp

<div class="panel-table card" id="table-{{ $identifier }}">

    {{-- ===== HEADER (Title & Toolbar) ===== --}}
    <div class="row">
        <div class="col-md-6">
            <h3 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-5">
                {{ $table->title() ?? 'Table' }}
            </h3>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-end align-items-center gap-2 mb-3">
                {{-- Bulk Actions Dropdown --}}
                @if($hasBulkActions && $tableConfig->areActionsEnabled())
                    <div class="dropdown">
                        <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="bulkActionsDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('core::general.operations.bulk_actions') }}
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="bulkActionsDropdown">
                            @foreach($bulkActions as $action)
                                @if($action instanceof \NovinTech\AdminBuilder\Builders\TableBuilder\Actions\BulkActionGroup)
                                    @foreach($action->getActions() as $subAction)
                                        <li>
                                            <a class="dropdown-item bulk-action-confirm fs-sm" href="#"
                                                data-action="{{ get_class($subAction) }}"
                                                data-confirm="{{ $subAction->needsConfirmation() ? $subAction->getConfirmationMessage() : '' }}">
                                                @if($subAction->getIcon())
                                                    <i class="{{ $subAction->getIcon() }}"></i>
                                                @endif
                                                {{ $subAction->getLabel() }}
                                            </a>
                                        </li>
                                    @endforeach
                                @else
                                    <li>
                                        <a class="dropdown-item bulk-action-confirm fs-sm" href="#"
                                            data-action="{{ get_class($action) }}"
                                            data-confirm="{{ $action->needsConfirmation() ? $action->getConfirmationMessage() : '' }}">
                                            @if($action->getIcon())
                                                <i class="{{ $action->getIcon() }}"></i>
                                            @endif
                                            {{ $action->getLabel() }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Toolbar Buttons --}}
                @foreach($toolbarButtons as $button)
                    {!! $button->render(null, $identifier) !!}
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== FILTERS SECTION (Accordion) ===== --}}
    @if($tableConfig->areFiltersEnabled() && count($filters) > 0)
    <div class="accordion" id="kt_filter_section">
        <div class="accordion-item">
            <h2 class="accordion-header" id="kt_accordion_1_header_1">
                <button class="accordion-button fs-6 fw-semibold @if (!$hasFilter) collapsed @endif"
                    type="button" data-bs-toggle="collapse" data-bs-target="#kt_accordion_1_body_1" aria-expanded="false"
                    aria-controls="kt_accordion_1_body_1">
                    <i class="fa-solid fa-filter mx-2"></i> {{ __('core::table.filter') }}
                </button>
            </h2>
            <div id="kt_accordion_1_body_1"
                class="accordion-collapse collapse @if ($hasFilter) show @endif"
                aria-labelledby="kt_accordion_1_header_1" data-bs-parent="#kt_filter_section">
                <div class="accordion-body">
                    {{-- {{ route('admin.table.setFilters', $tablePrefix) }} --}}
                    <form method="POST" action="" class="mb-3" id="filter-form-{{ $identifier }}">
                        @csrf
                        <div class="row">
                            @foreach($filters as $filter)
                                @php
                                    $filterName = $filter->getName();
                                    $currentValue = $currentFilters[$filterName] ?? null;
                                    $filterType = $filter->getType();
                                @endphp

                                @if($filterType === 'TextFilter')
                                    <x-text containerClass="col-md-3 mb-2"
                                        label="{{ $filter->getLabel() }}"
                                        name="filters[{{ $filterName }}]"
                                        value="{{ $currentValue }}" />
                                @elseif($filterType === 'DateRangeFilter')
                                    @php
                                        $startDate = $currentValue ? $currentValue['from'] ?? null : null;
                                        $endDate = $currentValue ? $currentValue['to'] ?? null : null;
                                    @endphp
                                @elseif($filterType === 'SelectFilter')
                                    <x-select containerClass="col-md-3 mb-2"
                                        label="{{ $filter->getLabel() }}"
                                        name="filters[{{ $filterName }}]"
                                        :items="$filter->getOptions()"
                                        selectedItem="{{ $currentValue }}"
                                        allowSearch="true"
                                        allowClear="true" />
                                @else
                                    {!! $filter->render($identifier, $currentValue) !!}
                                @endif
                            @endforeach
                        </div>
                        <div class="row dir-ltr">
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary btn-sm">{{ __('core::table.filter') }}</button>
                                @if($hasFilter)
                                    <a href="{{ route('admin.table.clearFilters', $tablePrefix) }}" class="btn btn-secondary btn-sm">{{ __('core::table.remove_filter') }}</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ===== TABLE ===== --}}
    <div class="table-responsive">
        <table class="table table-striped table-row-bordered gy-5 gs-7" id="table-main-{{ $identifier }}">
            <thead>
                <tr class="fw-bold fs-6">
                    {{-- Bulk Actions Checkbox --}}
                    @if($hasBulkActions && $tableConfig->areBulkActionsEnabled())
                        <th class="text-center" style="width: 40px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="select_all">
                            </div>
                        </th>
                    @endif

                    {{-- ===== COLUMN HEADERS ===== --}}
                    @foreach($columns as $column)
                        <th class="text-center">

                            @if($column instanceof \NovinTech\AdminBuilder\Builders\TableBuilder\Columns\MergedColumn)
                                {{-- ===== ستون ترکیبی (Merged Column) ===== --}}
                                <div class="d-flex flex-column align-items-center">
                                    <div class="d-flex gap-2 align-items-center">
                                        @php
                                            $sortableColumns = $column->getSortableColumns();
                                        @endphp

                                        @if(count($sortableColumns) > 0 && $tableConfig->isSortingEnabled())
                                            @foreach($sortableColumns as $index => $sortable)
                                                @php
                                                    $isActive = $currentSort === $sortable['column'];
                                                    $nextSort = $isActive ? ($currentDirection === 'asc' ? 'desc' : null) : 'asc';
                                                @endphp
                                                {{-- {{ route('admin.table.setSorting', ['sortBy' => $sortable['column'], 'sortOrder' => $nextSort, 'prefix' => $tablePrefix]) }} --}}
                                                <a href=""
                                                   class="text-decoration-none sort-link {{ $isActive ? 'fw-bold text-primary' : 'text-dark' }}">
                                                    {{ $sortable['label'] }}
                                                    @if($isActive)
                                                        <span class="sort-icon ms-1">
                                                            <i class="fa fa-sort-{{ $currentDirection === 'asc' ? 'up' : 'down' }}"></i>
                                                        </span>
                                                    @else
                                                        <span class="sort-icon ms-1 text-muted">
                                                            <i class="fa fa-sort"></i>
                                                        </span>
                                                    @endif
                                                </a>
                                                @if($index < count($sortableColumns) - 1)
                                                    <span class="text-muted">/</span>
                                                @endif
                                            @endforeach
                                        @else
                                            {{-- بدون مرتب‌سازی --}}
                                            @foreach($column->getColumnLabels() as $index => $label)
                                                <span class="fw-semibold">{{ $label }}</span>
                                                @if($index < count($column->getColumnLabels()) - 1)
                                                    <span class="text-muted">/</span>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                            @else
                                {{-- ===== ستون معمولی (Regular Column) ===== --}}
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <span>{{ $column->getLabel() }}</span>

                                    @if($column->isSortable() && $tableConfig->isSortingEnabled())
                                        @php
                                            $isActive = $currentSort === $column->getName();
                                            $nextSort = $isActive ? ($currentDirection === 'asc' ? 'desc' : null) : 'asc';
                                        @endphp
                                        {{-- {{ route('admin.table.setSorting', ['sortBy' => $column->getName(), 'sortOrder' => $nextSort, 'prefix' => $tablePrefix]) }} --}}
                                        <a href=""
                                           class="sort-link text-decoration-none {{ $isActive ? 'text-primary' : 'text-muted' }}">
                                            @if($isActive)
                                                <i class="fa fa-sort-{{ $currentDirection === 'asc' ? 'up' : 'down' }}"></i>
                                            @else
                                                <i class="fa fa-sort"></i>
                                            @endif
                                        </a>
                                    @endif
                                </div>
                            @endif

                        </th>
                    @endforeach

                    {{-- Actions Column --}}
                    @if($tableConfig->areActionsEnabled() && count($actions) > 0)
                        <th class="text-center">{{ __('core::table.actions') }}</th>
                    @endif
                </tr>
            </thead>
            <tbody id="table-body-{{ $identifier }}">
                @forelse($data as $row)
                    <tr data-row-id="{{ $row->getKey() }}">
                        @if($hasBulkActions && $tableConfig->areBulkActionsEnabled())
                            <td class="text-center">
                                <div class="form-check">
                                    <input class="form-check-input bulk-checkbox" type="checkbox" name="bulk_ids[]"
                                        value="{{ encryptValue($row->getKey(), 'ids') }}">
                                </div>
                            </td>
                        @endif

                        @foreach($columns as $column)
                            <td class="fw-normal fs-6 text-center">
                                {!! $column->render($row) !!}
                            </td>
                        @endforeach

                        @if($tableConfig->areActionsEnabled() && count($actions) > 0)
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                    {{ __('core::table.actions') }}
                                    <i class="ki-duotone ki-down fs-5 ms-1"></i>
                                </a>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-150px py-2"
                                    data-kt-menu="true">
                                    @foreach($actions as $action)
                                        <div class="menu-item">
                                            {!! $action->render($row, $identifier) !!}
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td class="text-center" colspan="{{ ($hasBulkActions && $tableConfig->areBulkActionsEnabled() ? 1 : 0) + count($columns) + ($tableConfig->areActionsEnabled() && count($actions) > 0 ? 1 : 0) }}">
                            <div class="d-flex flex-column align-items-center no-record-found">
                                <img src="{{ asset('vendor/core/images/no_record.png') }}" alt="No Record" class="mb-2">
                                <span>{{ __('core::table.no_record_found') }}</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ===== PAGINATION ===== --}}
    @if($tableConfig->isPaginationEnabled() && $data->hasPages())
    <div class="card-footer bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">{{ __('core::table.show') }}</span>
            <select class="form-select form-select-sm" id="per-page-{{ $identifier }}" style="width: 70px;">
                @foreach($perPageOptions as $option)
                    <option value="{{ $option }}" {{ $data->perPage() == $option ? 'selected' : '' }}>{{ $option }}</option>
                @endforeach
            </select>
            <span class="text-muted small">{{ __('core::table.entries') }}</span>
            <span class="text-muted small ms-2">({{ $total }} {{ __('core::table.total') }})</span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary pagination-btn" data-page="prev" {{ $data->onFirstPage() ? 'disabled' : '' }}>
                {{ __('core::table.previous') }}
            </button>

            <div class="d-flex gap-1">
                @for($i = 1; $i <= $data->lastPage(); $i++)
                    @if($i == 1 || $i == $data->lastPage() || ($i >= $data->currentPage() - 2 && $i <= $data->currentPage() + 2))
                        <button class="btn btn-sm page-num {{ $i == $data->currentPage() ? 'btn-primary' : 'btn-outline-secondary' }}"
                                data-page="{{ $i }}">
                            {{ $i }}
                        </button>
                    @elseif($i == $data->currentPage() - 3 || $i == $data->currentPage() + 3)
                        <button class="btn btn-sm btn-outline-secondary" disabled>...</button>
                    @endif
                @endfor
            </div>

            <button class="btn btn-sm btn-outline-secondary pagination-btn" data-page="next" {{ !$data->hasMorePages() ? 'disabled' : '' }}>
                {{ __('core::table.next') }}
            </button>

            <div class="d-flex align-items-center gap-1 ms-2">
                <span class="text-muted small">{{ __('core::table.go_to') }}</span>
                <input type="number" id="jump-page-{{ $identifier }}" min="1" max="{{ $data->lastPage() }}"
                       class="form-control form-control-sm" style="width: 60px;">
            </div>
        </div>
    </div>
    @endif

    {{-- Hidden form for bulk actions --}}
    <form id="bulkActionForm" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="ids[]" id="bulkIds">
    </form>
</div>

{{-- ===== SCRIPTS ===== --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function() {
        var tableId = '{{ $identifier }}';
        var useAjax = {{ $useAjax ? 'true' : 'false' }};

        // ============================================================
        // 1. SELECT ALL / BULK CHECKBOXES
        // ============================================================
        var selectAllCheckbox = $('#select_all');
        var bulkCheckboxes = $('.bulk-checkbox');

        function updateSelectAllState() {
            var checkedCount = bulkCheckboxes.filter(':checked').length;
            var totalCount = bulkCheckboxes.length;
            if (checkedCount === 0) {
                selectAllCheckbox.prop('indeterminate', false).prop('checked', false);
            } else if (checkedCount === totalCount) {
                selectAllCheckbox.prop('indeterminate', false).prop('checked', true);
            } else {
                selectAllCheckbox.prop('indeterminate', true).prop('checked', false);
            }
        }

        selectAllCheckbox.on('change', function() {
            var isChecked = $(this).prop('checked');
            bulkCheckboxes.prop('checked', isChecked);
            updateSelectAllState();
        });

        bulkCheckboxes.on('change', function() {
            updateSelectAllState();
        });

        updateSelectAllState();

        // ============================================================
        // 2. BULK ACTIONS (with SweetAlert2)
        // ============================================================
        $(document).on('click', '.bulk-action-confirm', function(e) {
            e.preventDefault();

            var $btn = $(this);
            var action = $btn.data('action');
            var confirmMsg = $btn.data('confirm');

            var selectedIds = $('.bulk-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedIds.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: '{{ __("core::message.no_item_selected") }}',
                    text: '{{ __("core::message.select_items_to_perform_action") }}',
                    confirmButtonText: '{{ __("core::message.ok") }}'
                });
                return;
            }

            if (confirmMsg) {
                Swal.fire({
                    title: '{{ __("core::message.are_you_sure") }}',
                    text: confirmMsg,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: '{{ __("core::message.yes") }}',
                    cancelButtonText: '{{ __("core::message.no") }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitBulkAction(action, selectedIds);
                    }
                });
            } else {
                submitBulkAction(action, selectedIds);
            }
        });

        function submitBulkAction(action, ids) {
            var form = $('#bulkActionForm');
            form.find('input[name="ids[]"]').remove();
            ids.forEach(function(id) {
                form.append('<input type="hidden" name="ids[]" value="' + id + '">');
            });
            form.attr('action', '{{ route("panel.bulk-action") }}')
                .append('<input type="hidden" name="action" value="' + action + '">')
                .append('<input type="hidden" name="table_class" value="{{ get_class($table) }}">')
                .append('<input type="hidden" name="identifier" value="{{ $identifier }}">')
                .submit();
        }

        // ============================================================
        // 3. ROW ACTIONS (delete/confirm with SweetAlert2)
        // ============================================================
        $(document).on('click', '.delete-button', function(e) {
            e.preventDefault();
            var $form = $(this).closest('form');
            Swal.fire({
                title: '{{ __("core::message.delete") }}',
                text: '{{ __("core::message.are_you_sure_operation") }}',
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                cancelButtonText: '{{ __("core::message.no") }}',
                confirmButtonText: '{{ __("core::message.yes") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    $form.submit();
                }
            });
        });

        $(document).on('click', '.confirm-action', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var actionUrl = $btn.data('action-url');
            var method = $btn.data('method') || 'POST';
            var title = $btn.data('title') || '';
            var text = $btn.data('text') || '';
            var confirmText = $btn.data('confirm-text') || '{{ __("core::message.yes") }}';
            var cancelText = $btn.data('cancel-text') || '{{ __("core::message.no") }}';

            Swal.fire({
                title: title,
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: confirmText,
                cancelButtonText: cancelText
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = $('<form>', {
                        method: 'POST',
                        action: actionUrl,
                        style: 'display: none;'
                    });
                    form.append('@csrf');
                    if (method.toUpperCase() !== 'POST') {
                        form.append('<input type="hidden" name="_method" value="' + method.toUpperCase() + '">');
                    }
                    $('body').append(form);
                    form.submit();
                }
            });
        });

        // ============================================================
        // 4. PAGINATION
        // ============================================================
        $(document).on('click', '.pagination-btn', function() {
            var page = $(this).data('page');
            var currentPage = {{ $data->currentPage() }};
            var lastPage = {{ $data->lastPage() }};
            var newPage = currentPage;

            if (page === 'prev') {
                newPage = Math.max(1, currentPage - 1);
            } else if (page === 'next') {
                newPage = Math.min(lastPage, currentPage + 1);
            }

            var url = '{{ url()->current() }}' +
                '?page=' + newPage +
                '&per_page=' + $('#per-page-{{ $identifier }}').val();

            window.location.href = url;
        });

        $(document).on('click', '.page-num', function() {
            var page = $(this).data('page');
            var url = '{{ url()->current() }}' +
                '?page=' + page +
                '&per_page=' + $('#per-page-{{ $identifier }}').val();

            window.location.href = url;
        });

        $('#jump-page-{{ $identifier }}').on('keypress', function(e) {
            if (e.which === 13) {
                var page = parseInt($(this).val());
                var lastPage = {{ $data->lastPage() }};
                if (page >= 1 && page <= lastPage) {
                    var url = '{{ url()->current() }}' +
                        '?page=' + page +
                        '&per_page=' + $('#per-page-{{ $identifier }}').val();

                    window.location.href = url;
                }
            }
        });

        $('#per-page-{{ $identifier }}').on('change', function() {
            var url = '{{ url()->current() }}' +
                '?page=1' +
                '&per_page=' + $(this).val();

            window.location.href = url;
        });
    });
</script>
@endpush
