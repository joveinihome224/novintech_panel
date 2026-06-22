<?php

namespace NovinTech\AdminBuilder\Builders\TableBuilder\Actions;

/**
 * Class BulkActionGroup
 *
 * Represents a dropdown group that contains multiple bulk actions.
 * Used in PanelTable to organize bulk operations like delete, export,
 * activate, etc.
 *
 * Example:
 * BulkActionGroup::make('Bulk Actions')
 *     ->icon('fas fa-cog')
 *     ->add($deleteAction)
 *     ->add($exportAction);
 *
 * @package NovinTech\AdminBuilder\Builders\TableBuilder\Actions
 */
class BulkActionGroup
{
    /** @var string Group label */
    protected string $label;

    /** @var string|null Icon class */
    protected ?string $icon = null;

    /**
     * List of actions inside the group.
     *
     * @var Action[]
     */
    protected array $actions = [];

    /** @var string Dropdown alignment (left|right) */
    protected string $align = 'right';

    /** @var string Button color preset */
    protected string $color = 'primary';

    /** @var string Button size (xs|sm|md|lg) */
    protected string $size = 'sm';

    /** @var bool Hide group */
    protected bool $hidden = false;

    /** @var string|null Required permission */
    protected ?string $permission = null;

    /**
     * Create a new BulkActionGroup instance.
     *
     * @param string $label
     * @return static
     */
    public static function make(string $label): self
    {
        $instance = new self();
        $instance->label = $label;

        return $instance;
    }

    /**
     * Set group icon.
     *
     * @param string $icon
     * @return $this
     */
    public function icon(string $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    /**
     * Add a single action to the group.
     *
     * @param Action $action
     * @return $this
     */
    public function add(Action $action): self
    {
        $this->actions[] = $action;

        return $this;
    }

    /**
     * Add multiple actions to the group.
     *
     * @param Action[] $actions
     * @return $this
     */
    public function addMany(array $actions): self
    {
        $this->actions = array_merge($this->actions, $actions);

        return $this;
    }

    /**
     * Set dropdown alignment.
     *
     * left | right
     *
     * @param string $align
     * @return $this
     */
    public function align(string $align): self
    {
        $this->align = $align;

        return $this;
    }

    /**
     * Set group color.
     *
     * @param string $color
     * @return $this
     */
    public function color(string $color): self
    {
        $this->color = $color;

        return $this;
    }

    /**
     * Set button size.
     *
     * xs | sm | md | lg
     *
     * @param string $size
     * @return $this
     */
    public function size(string $size): self
    {
        $this->size = $size;

        return $this;
    }

    /**
     * Hide or show the group.
     *
     * @param bool $hidden
     * @return $this
     */
    public function hidden(bool $hidden = true): self
    {
        $this->hidden = $hidden;

        return $this;
    }

    /**
     * Require permission for this group.
     *
     * @param string $permission
     * @return $this
     */
    public function permission(string $permission): self
    {
        $this->permission = $permission;

        return $this;
    }

    /**
     * Get group label.
     */
    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * Get icon class.
     */
    public function getIcon(): ?string
    {
        return $this->icon;
    }

    /**
     * Get all actions.
     *
     * @return Action[]
     */
    public function getActions(): array
    {
        return $this->actions;
    }

    /**
     * Get dropdown alignment.
     */
    public function getAlign(): string
    {
        return $this->align;
    }

    /**
     * Get color preset.
     */
    public function getColor(): string
    {
        return $this->color;
    }

    /**
     * Get button size.
     */
    public function getSize(): string
    {
        return $this->size;
    }

    /**
     * Determine if group is hidden.
     */
    public function isHidden(): bool
    {
        return $this->hidden;
    }

    /**
     * Check if current user has permission to see this group.
     */
    public function hasPermission(): bool
    {
        if ($this->permission) {
            return auth(config("adminbuilder.guard"))->user()?->can($this->permission) ?? false;
        }

        return true;
    }

    /**
     * Determine if the group should be displayed.
     */
    public function shouldShow(): bool
    {
        if ($this->hidden) {
            return false;
        }

        if (!$this->hasPermission()) {
            return false;
        }

        return !empty($this->actions);
    }
}
