<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Modal Component - Reusable modal dialog.
 *
 * Features:
 * - Multiple sizes (sm, md, lg, xl, full)
 * - Close on backdrop click option
 * - Close on ESC key option
 * - Customizable confirm/cancel buttons
 * - Alpine.js driven interactivity
 *
 * @package App\View\Components\Panel\Ui
 */
class Modal extends Component
{
    /**
     * Unique modal identifier.
     *
     * @var string
     */
    public string $id;

    /**
     * Modal title.
     *
     * @var string
     */
    public string $title;

    /**
     * Modal size.
     *
     * @var string
     */
    public string $size;

    /**
     * Whether clicking on the backdrop closes the modal.
     *
     * @var bool
     */
    public bool $closeOnBackdrop;

    /**
     * Whether pressing the ESC key closes the modal.
     *
     * @var bool
     */
    public bool $closeOnEscape;

    /**
     * Whether to show the close button in the header.
     *
     * @var bool
     */
    public bool $showCloseButton;

    /**
     * Text for the confirm button.
     *
     * @var string|null
     */
    public ?string $confirmText;

    /**
     * Text for the cancel button.
     *
     * @var string|null
     */
    public ?string $cancelText;

    /**
     * Whether to show the confirm button.
     *
     * @var bool
     */
    public bool $showConfirm;

    /**
     * Whether to show the cancel button.
     *
     * @var bool
     */
    public bool $showCancel;

    /**
     * Color for the confirm button.
     *
     * @var string
     */
    public string $confirmColor;

    /**
     * Create a new modal component instance.
     *
     * @param string $id
     * @param string $title
     * @param string $size
     * @param bool $closeOnBackdrop
     * @param bool $closeOnEscape
     * @param bool $showCloseButton
     * @param string|null $confirmText
     * @param string|null $cancelText
     * @param bool $showConfirm
     * @param bool $showCancel
     * @param string $confirmColor
     */
    public function __construct(
        string $id,
        string $title = '',
        string $size = 'md',
        bool $closeOnBackdrop = true,
        bool $closeOnEscape = true,
        bool $showCloseButton = true,
        ?string $confirmText = null,
        ?string $cancelText = null,
        bool $showConfirm = false,
        bool $showCancel = true,
        string $confirmColor = 'primary'
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->size = $size;
        $this->closeOnBackdrop = $closeOnBackdrop;
        $this->closeOnEscape = $closeOnEscape;
        $this->showCloseButton = $showCloseButton;
        $this->confirmText = $confirmText;
        $this->cancelText = $cancelText;
        $this->showConfirm = $showConfirm;
        $this->showCancel = $showCancel;
        $this->confirmColor = $confirmColor;
    }

    /**
     * Get the max width class based on modal size.
     *
     * @return string
     */
    public function getMaxWidthClass(): string
    {
        $sizes = [
            'sm' => 'max-w-sm',
            'md' => 'max-w-md',
            'lg' => 'max-w-lg',
            'xl' => 'max-w-xl',
            'full' => 'max-w-full mx-4',
        ];

        return $sizes[$this->size] ?? 'max-w-md';
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.modal');
    }
}
