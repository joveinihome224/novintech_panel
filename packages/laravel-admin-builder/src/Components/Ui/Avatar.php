<?php

namespace NovinTech\AdminBuilder\Components\Ui;

use Illuminate\View\Component;

/**
 * Avatar Component - Reusable user avatar.
 *
 * Displays an image with fallback to initials when no image is provided.
 * Supports various sizes and shapes.
 *
 * @package App\View\Components\Panel\Ui
 */
class Avatar extends Component
{
    /**
     * Image URL for the avatar.
     *
     * @var string|null
     */
    public ?string $src;

    /**
     * User name (used for initials fallback).
     *
     * @var string|null
     */
    public ?string $name;

    /**
     * Avatar size.
     *
     * @var string
     */
    public string $size;

    /**
     * Background color for initials fallback.
     *
     * @var string
     */
    public string $color;

    /**
     * Whether to add a border around the avatar.
     *
     * @var bool
     */
    public bool $bordered;

    /**
     * Whether the avatar is clickable (link).
     *
     * @var string|null
     */
    public ?string $link;

    /**
     * Create a new avatar component instance.
     *
     * @param string|null $src
     * @param string|null $name
     * @param string $size
     * @param string $color
     * @param bool $bordered
     * @param string|null $link
     */
    public function __construct(
        ?string $src = null,
        ?string $name = null,
        string $size = 'md',
        string $color = 'gray',
        bool $bordered = false,
        ?string $link = null
    ) {
        $this->src = $src;
        $this->name = $name;
        $this->size = $size;
        $this->color = $color;
        $this->bordered = $bordered;
        $this->link = $link;
    }

    /**
     * Get the size in pixels.
     *
     * @return int
     */
    public function getSizePixels(): int
    {
        $sizes = [
            'xs' => 24,
            'sm' => 32,
            'md' => 40,
            'lg' => 48,
            'xl' => 64,
            '2xl' => 96,
        ];

        return $sizes[$this->size] ?? 40;
    }

    /**
     * Get the size CSS class.
     *
     * @return string
     */
    public function getSizeClass(): string
    {
        $sizes = [
            'xs' => 'w-6 h-6',
            'sm' => 'w-8 h-8',
            'md' => 'w-10 h-10',
            'lg' => 'w-12 h-12',
            'xl' => 'w-16 h-16',
            '2xl' => 'w-24 h-24',
        ];

        return $sizes[$this->size] ?? 'w-10 h-10';
    }

    /**
     * Get the background color class.
     *
     * @return string
     */
    public function getColorClass(): string
    {
        $colors = [
            'blue' => 'bg-blue-500',
            'green' => 'bg-green-500',
            'red' => 'bg-red-500',
            'yellow' => 'bg-yellow-500',
            'purple' => 'bg-purple-500',
            'pink' => 'bg-pink-500',
            'indigo' => 'bg-indigo-500',
            'gray' => 'bg-gray-500',
        ];

        return $colors[$this->color] ?? 'bg-gray-500';
    }

    /**
     * Get the initials from the name.
     *
     * @return string
     */
    public function getInitials(): string
    {
        if (!$this->name) {
            return '?';
        }

        $words = explode(' ', trim($this->name));
        $initials = '';

        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= mb_substr($word, 0, 1, 'UTF-8');
            }
            if (mb_strlen($initials) >= 2) {
                break;
            }
        }

        return strtoupper($initials);
    }

    /**
     * Get the font size class for initials.
     *
     * @return string
     */
    public function getFontSize(): string
    {
        $sizes = [
            'xs' => 'text-xs',
            'sm' => 'text-sm',
            'md' => 'text-base',
            'lg' => 'text-lg',
            'xl' => 'text-xl',
            '2xl' => 'text-2xl',
        ];

        return $sizes[$this->size] ?? 'text-base';
    }

    /**
     * Get additional CSS classes.
     *
     * @return string
     */
    public function getAdditionalClasses(): string
    {
        $classes = ['inline-flex', 'items-center', 'justify-center', 'overflow-hidden'];

        if ($this->bordered) {
            $classes[] = 'ring-2 ring-white ring-offset-2';
        }

        return implode(' ', $classes);
    }

    /**
     * Get the view for the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('core::components.ui.avatar');
    }
}
