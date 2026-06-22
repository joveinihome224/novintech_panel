<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Actions;

use Closure;
use Illuminate\Database\Eloquent\Model;
use NovinTech\AdminBuilder\Builders\TableBuilder\PanelTable;

/**
 * Action - Handles row-level actions with full configuration
 *
 * Supports:
 * - Link actions (simple hyperlink)
 * - Form actions (submits a form with HTTP method)
 * - AJAX actions (asynchronous server call without page reload)
 * - Button actions (simple button with custom JavaScript)
 *
 * Features:
 * - Icon support (Bootstrap Icons)
 * - Color coding (primary, danger, success, warning, info, secondary)
 * - Confirmation dialogs
 * - Conditional visibility (based on row data or permissions)
 * - Custom success/error messages
 * - Redirect/reload after execution
 * - Loading states for AJAX actions
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Actions
 */
class Action
{
    // ========== PROPERTIES ==========

    protected string $label;
    protected ?string $icon = null;
    protected string $color = 'primary';
    protected string $type = 'button'; // link, form, ajax, button
    protected string|Closure|null $url = null;
    protected string $method = 'POST';
    protected bool $requiresConfirmation = false;
    protected string $confirmationMessage = 'Are you sure you want to perform this action?';
    protected ?Closure $visible = null;
    protected ?Closure $handler = null;
    protected string|Closure|null $successMessage = null;
    protected string|Closure|null $errorMessage = null;
    protected array $attributes = [];
    protected string $size = 'sm';
    protected bool $hidden = false;
    protected ?string $permission = null;
    protected string|Closure|null $onSuccess = null;
    protected bool $showLoading = true;
    protected string $loadingText = 'Processing...';

    // ========== FACTORY METHOD ==========

    public static function make(string $label): self
    {
        $instance = new self();
        $instance->label = $label;
        return $instance;
    }

    // ========== CONFIGURATION METHODS ==========

    public function icon(string $icon): self
    {
        $this->icon = $icon;
        return $this;
    }

    public function color(string $color): self
    {
        $this->color = $color;
        return $this;
    }

    public function size(string $size): self
    {
        $this->size = $size;
        return $this;
    }

    public function asLink(string|Closure $url): self
    {
        $this->type = 'link';
        $this->url = $url;
        $this->method = 'GET';
        return $this;
    }

    public function asForm(string|Closure $action, string $method = 'POST'): self
    {
        $this->type = 'form';
        $this->url = $action;
        $this->method = strtoupper($method);
        return $this;
    }

    public function asAjax(Closure $handler): self
    {
        $this->type = 'ajax';
        $this->handler = $handler;
        $this->method = 'POST';
        return $this;
    }

    public function asDelete(string|Closure|null $route = null): self
    {
        $this->color = 'danger';
        $this->requiresConfirmation = true;
        $this->confirmationMessage = 'Are you sure you want to delete this item?';
        $this->icon = 'bi-trash3';

        if ($route) {
            $this->asForm($route, 'DELETE');
        } else {
            $this->asAjax(function ($params) {
                $params['row']->delete();
                return ['message' => 'Item deleted successfully.'];
            });
        }

        return $this;
    }

    public function asEdit(string|Closure $url): self
    {
        $this->asLink($url);
        $this->icon = 'bi-pencil-square';
        $this->color = 'primary';
        return $this;
    }

    public function asView(string|Closure $url): self
    {
        $this->asLink($url);
        $this->icon = 'bi-eye';
        $this->color = 'info';
        return $this;
    }

    public function confirm(?string $message = null): self
    {
        $this->requiresConfirmation = true;
        if ($message) {
            $this->confirmationMessage = $message;
        }
        return $this;
    }

    public function when(Closure $callback): self
    {
        $this->visible = $callback;
        return $this;
    }

    public function permission(string $permission): self
    {
        $this->permission = $permission;
        return $this;
    }

    public function successMessage(string|Closure $message): self
    {
        $this->successMessage = $message;
        return $this;
    }

    public function errorMessage(string|Closure $message): self
    {
        $this->errorMessage = $message;
        return $this;
    }

    public function attributes(array $attributes): self
    {
        $this->attributes = array_merge($this->attributes, $attributes);
        return $this;
    }

    public function class(string $class): self
    {
        $this->attributes['class'] = ($this->attributes['class'] ?? '') . ' ' . $class;
        return $this;
    }

    public function hidden(bool $hidden = true): self
    {
        $this->hidden = $hidden;
        return $this;
    }

    public function onSuccess(string|Closure $action): self
    {
        $this->onSuccess = $action;
        return $this;
    }

    public function withoutLoading(): self
    {
        $this->showLoading = false;
        return $this;
    }

    public function loadingText(string $text): self
    {
        $this->loadingText = $text;
        return $this;
    }

    // ========== GETTERS ==========

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function getSize(): string
    {
        return $this->size;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function isAjax(): bool
    {
        return $this->type === 'ajax';
    }

    public function getHandler(): ?Closure
    {
        return $this->handler;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function needsConfirmation(): bool
    {
        return $this->requiresConfirmation;
    }

    public function getConfirmationMessage(): string
    {
        return $this->confirmationMessage;
    }

    public function getUrl(?Model $row = null): ?string
    {
        if ($this->url instanceof Closure) {
            return call_user_func($this->url, $row);
        }
        return $this->url;
    }

    public function shouldShow(?Model $row = null, ?PanelTable $table = null): bool
    {
        if ($this->hidden) {
            return false;
        }

        if ($this->visible) {
            return (bool) call_user_func($this->visible, $row, $table);
        }

        if ($this->permission) {
            return auth()->user()?->can($this->permission, $row) ?? false;
        }

        return true;
    }

    // ========== EXECUTION ==========

    public function execute(Model $row, PanelTable $table, array $extra = []): array
    {
        if (!$this->handler) {
            return [
                'success' => false,
                'message' => $this->getErrorMessage($row),
            ];
        }

        $result = call_user_func($this->handler, [
            'row' => $row,
            'table' => $table,
            'extra' => $extra,
        ]);

        if (!isset($result['message'])) {
            $result['message'] = $this->getSuccessMessage($row);
        }

        if (!isset($result['success'])) {
            $result['success'] = true;
        }

        return $result;
    }

    protected function getSuccessMessage(?Model $row = null): string
    {
        if ($this->successMessage instanceof Closure) {
            return call_user_func($this->successMessage, $row);
        }
        return $this->successMessage ?? 'Action completed successfully.';
    }

    protected function getErrorMessage(?Model $row = null): string
    {
        if ($this->errorMessage instanceof Closure) {
            return call_user_func($this->errorMessage, $row);
        }
        return $this->errorMessage ?? 'Action failed. Please try again.';
    }

    // ========== RENDER ==========

    /**
     * Render the action as an HTML element.
     *
     * @param Model|null $row The data row (for row-level actions)
     * @param string|null $tableId The table identifier (for AJAX actions)
     * @return string HTML output
     */
    public function render($row = null, ?string $tableId = null): string
    {
        if (is_string($row)) {
            $row = null;
        }

        if (!$this->shouldShow($row)) {
            return '';
        }

        $iconHtml = $this->icon ? "<i class=\"{$this->icon}\"></i> " : '';
        $labelHtml = $iconHtml . $this->label;

        // Determine button size class
        $sizeMap = [
            'xs' => 'btn-xs',
            'sm' => 'btn-sm',
            'md' => '',
            'lg' => 'btn-lg',
        ];
        $sizeClass = $sizeMap[$this->size] ?? '';

        // Determine button color class (Bootstrap 5)
        $colorMap = [
            'primary' => 'btn-primary',
            'secondary' => 'btn-secondary',
            'success' => 'btn-success',
            'danger' => 'btn-danger',
            'warning' => 'btn-warning',
            'info' => 'btn-info',
            'light' => 'btn-light',
            'dark' => 'btn-dark',
        ];
        $colorClass = $colorMap[$this->color] ?? 'btn-primary';

        // Build additional attributes
        $attrsHtml = '';
        foreach ($this->attributes as $key => $value) {
            $attrsHtml .= " {$key}=\"" . htmlspecialchars($value) . '"';
        }

        // ===== LINK TYPE =====
        if ($this->type === 'link') {
            $url = $this->getUrl($row);
            $outlineMap = [
                'primary' => 'btn-outline-primary',
                'secondary' => 'btn-outline-secondary',
                'success' => 'btn-outline-success',
                'danger' => 'btn-outline-danger',
                'warning' => 'btn-outline-warning',
                'info' => 'btn-outline-info',
            ];
            $btnClass = $outlineMap[$this->color] ?? 'btn-outline-primary';
            return "<a href=\"{$url}\" class=\"btn {$btnClass} {$sizeClass}\" {$attrsHtml}>{$labelHtml}</a>";
        }

        // ===== FORM TYPE =====
        if ($this->type === 'form') {
            $action = $this->getUrl($row);
            $csrf = csrf_field();
            $methodField = $this->method !== 'POST' ? method_field($this->method) : '';
            $confirmAttr = $this->requiresConfirmation ? "onsubmit=\"return confirm('{$this->confirmationMessage}')\"" : '';

            return <<<HTML
            <form action="{$action}" method="POST" style="display: inline;" {$confirmAttr}>
                {$csrf}
                {$methodField}
                <button type="submit" class="btn {$colorClass} {$sizeClass}" {$attrsHtml}>
                    {$labelHtml}
                </button>
            </form>
            HTML;
        }

        // ===== AJAX TYPE =====
        if ($this->type === 'ajax') {
            $confirmData = $this->requiresConfirmation ? "data-confirm='{$this->confirmationMessage}'" : '';

            // ✅ استفاده از spl_object_hash به جای serialize
            $actionId = md5($this->label . spl_object_hash($this));

            $loadingAttr = $this->showLoading ? "data-loading-text='{$this->loadingText}'" : '';
            $tableClass = $this->getTableClass();
            $rowId = $row?->getKey() ?? 'null';

            return <<<HTML
        <button type="button"
                class="btn {$colorClass} {$sizeClass}"
                data-ajax-action="true"
                data-table-id="{$tableId}"
                data-row-id="{$rowId}"
                data-action-id="{$actionId}"
                data-table-class="{$tableClass}"
                {$confirmData}
                {$loadingAttr}
                {$attrsHtml}>
            {$labelHtml}
        </button>
        HTML;
        }

        // ===== BUTTON TYPE (default) =====
        $confirmAttr = $this->requiresConfirmation ? "onclick=\"return confirm('{$this->confirmationMessage}')\"" : '';
        return <<<HTML
        <button type="button" class="btn {$colorClass} {$sizeClass}" {$confirmAttr} {$attrsHtml}>
            {$labelHtml}
        </button>
        HTML;
    }

    /**
     * Get the table class for AJAX requests.
     *
     * @return string
     */
    protected function getTableClass(): string
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10);
        foreach ($trace as $item) {
            if (isset($item['object']) && $item['object'] instanceof PanelTable) {
                return get_class($item['object']);
            }
        }
        return '';
    }
}
