<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Alert Component - Reusable alert messages.
 *
 * Supports:
 * - Success, error, warning, info types
 * - Dismissible option
 * - Icon support
 *
 * @package App\View\Components\Panel\Ui
 */
class Alert extends Component
{
    /**
     * Alert type.
     *
     * @var string
     */
    public string $type;

    /**
     * Alert message text.
     *
     * @var string|null
     */
    public ?string $message;

    /**
     * Whether the alert is dismissible.
     *
     * @var bool
     */
    public bool $dismissible;

    /**
     * Icon class name.
     *
     * @var string|null
     */
    public ?string $icon;

    /**
     * Create a new alert component instance.
     *
     * @param string $type
     * @param string|null $message
     * @param bool $dismissible
     * @param string|null $icon
     */
    public function __construct(
        string $type = 'info',
        ?string $message = null,
        bool $dismissible = false,
        ?string $icon = null
    ) {
        $this->type = $type;
        $this->message = $message;
        $this->dismissible = $dismissible;
        $this->icon = $icon ?? $this->getDefaultIcon();
    }

    /**
     * Get the default icon for each alert type.
     *
     * @return string
     */
    protected function getDefaultIcon(): string
    {
        return match ($this->type) {
            'success' => 'fas fa-check-circle',
            'error' => 'fas fa-exclamation-circle',
            'warning' => 'fas fa-exclamation-triangle',
            default => 'fas fa-info-circle',
        };
    }

    /**
     * Get the CSS classes for the alert based on type.
     *
     * @return string
     */
    public function getClasses(): string
    {
        $types = [
            'success' => 'bg-green-50 border-green-400 text-green-800',
            'error' => 'bg-red-50 border-red-400 text-red-800',
            'warning' => 'bg-yellow-50 border-yellow-400 text-yellow-800',
            'info' => 'bg-blue-50 border-blue-400 text-blue-800',
        ];

        $baseClasses = 'relative rounded-lg border p-4';

        return $baseClasses . ' ' . ($types[$this->type] ?? $types['info']);
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.alert');
    }
}
