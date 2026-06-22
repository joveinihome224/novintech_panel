<?php

namespace NovinTech\AdminBuilder\Services\Menu;

use Closure;

class MenuItem
{
    public string $label;

    public ?string $icon = null;
    public ?string $route = null;
    public array $params = [];

    /** @var MenuItem[] */
    public array $children = [];

    public ?string $permission = null;
    public int $sort = 0;

    public array $attributes = [];

    protected array $activeRoutes = [];
    protected ?Closure $activeCallback = null;

    protected mixed $badgeValue = null;
    protected string $badgeColor = 'primary';
    protected string $badgeStyle = 'circle';

    /* -------------------------
     | NEW FIELDS FOR GROUPING
     |--------------------------
    */
    protected ?string $index = null;   // unique parent key
    protected ?string $group = null;   // which parent to attach to


    public function __construct(string $label)
    {
        $this->label = $label;
    }

    public static function make(string $label): static
    {
        return new static($label);
    }

    /* -------------------------
     | BASIC CONFIG
     |--------------------------
    */

    public function icon(string $icon): static
    {
        $this->icon = $icon;
        return $this;
    }

    public function route(string $route,array $params=[]): static
    {
        $this->route = $route;
        $this->params = $params;
        return $this;
    }

    /**
     * Set hard-coded children
     */
    public function children(array $children): static
    {
        $this->children = $children;
        return $this;
    }

    public function can(string $permission): static
    {
        $this->permission = $permission;
        return $this;
    }

    public function sort(int $sort): static
    {
        $this->sort = $sort;
        return $this;
    }

    public function attributes(array $attributes): static
    {
        $this->attributes = $attributes;
        return $this;
    }

    /* -------------------------
     | NEW: GROUPING
     |--------------------------
    */

    /**
     * Assign a unique key for this menu item (as parent).
     */
    public function index(string $key): static
    {
        $this->index = $key;
        return $this;
    }

    /**
     * Put this item under a parent index.
     */
    public function group(string $key): static
    {
        $this->group = $key;
        return $this;
    }

    public function getIndex(): ?string
    {
        return $this->index;
    }

    public function getGroup(): ?string
    {
        return $this->group;
    }


    /* -------------------------
     | ACTIVE STATE HANDLING
     |--------------------------
    */

    public function activeOn(string|array $routes): static
    {
        $this->activeRoutes = array_merge(
            $this->activeRoutes,
            (array) $routes
        );

        return $this;
    }

    public function activeWhen(Closure $callback): static
    {
        $this->activeCallback = $callback;
        return $this;
    }

    public function isActive(): bool
    {
        if ($this->activeCallback && ($this->activeCallback)()) {
            return true;
        }

        foreach ($this->activeRoutes as $route) {
            if (request()->routeIs($route)) {
                return true;
            }
        }

        if ($this->route && request()->routeIs($this->route)) {
            return true;
        }

        foreach ($this->children as $child) {
            if ($child->isActive()) {
                return true;
            }
        }

        return false;
    }

    /* -------------------------
     | BADGE
     |--------------------------
    */

    public function badge(string|int|Closure|null $value, string $color = 'primary', string $style = 'circle'): static
    {
        $this->badgeValue = $value;
        $this->badgeColor = $color;
        $this->badgeStyle = $style;

        return $this;
    }

    public function getBadge(): ?array
    {
        if ($this->badgeValue === null) {
            return null;
        }

        $value = $this->badgeValue instanceof Closure
            ? ($this->badgeValue)()
            : $this->badgeValue;

        if ($value === null || $value === '') {
            return null;
        }

        return [
            'value' => $value,
            'color' => $this->badgeColor,
            'style' => $this->badgeStyle,
        ];
    }

    /* -------------------------
     | VISIBILITY
     |--------------------------
    */

    public function hasChildren(): bool
    {
        return count($this->children) > 0;
    }

    public function visible(): bool
    {
        if ($this->permission && !auth()->user()?->can($this->permission)) {
            return false;
        }

        if ($this->hasChildren()) {
            return collect($this->children)
                ->filter(fn (MenuItem $child) => $child->visible())
                ->isNotEmpty();
        }

        return true;
    }

    public function getVisibleChildren(): array
    {
        return collect($this->children)
            ->filter(fn(MenuItem $child) => $child->visible())
            ->sortBy('sort')
            ->values()
            ->all();
    }

    /* -------------------------
     | ARRAY OUTPUT
     |--------------------------
    */

    public function toArray(): array
    {
        return [
            'label' => $this->label,
            'icon' => $this->icon,
            'route' => $this->route,
            'route_params' => $this->params,
            'active' => $this->isActive(),
            'badge' => $this->getBadge(),
            'children' => array_map(
                fn(MenuItem $child) => $child->toArray(),
                $this->getVisibleChildren()
            ),
            'attributes' => $this->attributes,
        ];
    }
}
