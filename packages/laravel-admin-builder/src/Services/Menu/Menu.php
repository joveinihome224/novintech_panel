<?php

namespace NovinTech\AdminBuilder\Services\Menu;

class Menu
{
    /**
     * @var array<MenuItem>
     */
    protected array $items = [];

    public static function make(): static
    {
        return new static();
    }

    public function add(MenuItem $item): static
    {
        $this->items[] = $item;

        return $this;
    }

    public function merge(Menu|array $items): static
    {
        if ($items instanceof Menu) {
            $items = $items->getItems();
        }

        foreach ($items as $item) {
            if ($item instanceof MenuItem) {
                $this->add($item);
            }
        }

        return $this;
    }

    /**
     * @return array<MenuItem>
     */
    public function getItems(): array
    {
        return collect($this->items)
            ->filter(fn(MenuItem $item) => $item->visible())
            ->sortBy('sort')
            ->values()
            ->all();
    }

    public function toArray(): array
    {
        return array_map(
            fn(MenuItem $item) => $item->toArray(),
            $this->getItems()
        );
    }
}
